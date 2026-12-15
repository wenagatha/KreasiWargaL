<?php

namespace App\Jobs;

use App\Models\Karya;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

/**
 * Cek poster dengan detektor AI setelah peserta mengirim karya.
 * Hasilnya HANYA menandai karya untuk ditinjau panitia, tidak menolak otomatis.
 *
 * Driver (config services.detector.driver):
 *   'sightengine' -> API Sightengine, langsung dari Laravel (tanpa Python)
 *   'service'     -> service Python (service/app.py), perlu VPS
 */
class CheckPosterWithDetector implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public function __construct(public int $karyaId, public string $absolutePath) {}

    public function handle(): void
    {
        $ext = strtolower(pathinfo($this->absolutePath, PATHINFO_EXTENSION));
        if (! is_file($this->absolutePath)) {
            $this->simpan(['ai_status' => 'gagal', 'perlu_cek_ai' => true]);

            return;
        }

        // Sightengine tidak menerima PDF -> serahkan ke panitia untuk dicek manual
        if ($ext === 'pdf' && config('services.detector.driver') === 'sightengine') {
            $this->simpan(['ai_status' => 'dilewati', 'perlu_cek_ai' => true]);

            return;
        }

        try {
            [$skor, $jejak] = config('services.detector.driver') === 'service'
                ? $this->viaService()
                : $this->viaSightengine();
        } catch (ConnectionException|RequestException $e) {
            $this->failed($e);

            return;
        }

        $this->simpan([
            'ai_skor' => $skor,
            'ai_jejak' => implode(',', $jejak),
            'ai_status' => 'selesai',
            'perlu_cek_ai' => $skor >= (float) config('services.detector.threshold') || $jejak !== [],
        ]);
    }

    public function failed(\Throwable $e): void
    {
        // Detektor mati / kuota habis: jangan loloskan diam-diam, tandai untuk cek manual
        report($e);
        $this->simpan(['ai_status' => 'gagal', 'perlu_cek_ai' => true]);
    }

    /** @return array{0: float, 1: list<string>} */
    private function viaSightengine(): array
    {
        $verify = config('services.detector.cafile') ?: true;

        $res = Http::withOptions(['verify' => $verify])
            ->timeout(30)
            ->attach('media', file_get_contents($this->absolutePath), basename($this->absolutePath))
            ->post('https://api.sightengine.com/1.0/check.json', [
                'models' => 'genai',
                'api_user' => config('services.detector.user'),
                'api_secret' => config('services.detector.secret'),
            ])
            ->throw();

        // Cek lagi nama field ini di dokumentasi Sightengine kalau responsnya beda
        return [(float) $res->json('type.ai_generated', 0), []];
    }

    /** @return array{0: float, 1: list<string>} */
    private function viaService(): array
    {
        $res = Http::withHeaders(['X-Token' => config('services.detector.token')])
            ->timeout(60)
            ->attach('file', file_get_contents($this->absolutePath), basename($this->absolutePath))
            ->post(rtrim(config('services.detector.url'), '/').'/detect')
            ->throw();

        return [(float) $res->json('score', 0), (array) $res->json('metadata_flags', [])];
    }

    private function simpan(array $values): void
    {
        Karya::find($this->karyaId)?->update($values);
    }
}
