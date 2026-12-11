<?php

namespace App\Http\Controllers;

use App\Support\CompetitionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Jobs\CheckPosterWithDetector;

class CompetitionController extends Controller
{
    public function registration(string $category): View|RedirectResponse
    {
        $competition = CompetitionCatalog::find($category);
        abort_unless($competition, 404);
        $user = $this->participant();
        if (! $user) {
            return redirect()->route('login', ['next' => route('registration.show', $category, false)]);
        }

        $registration = DB::table('pendaftaran as p')
            ->leftJoin('karya as k', 'k.pendaftaran_id', '=', 'p.id')
            ->where('p.pengguna_id', $user->id)->where('p.lomba_id', $competition->id)
            ->select('p.*', 'k.id as karya_id')
            ->first();

        return view('participant.registration', compact('competition', 'registration', 'user'));
    }

    public function saveRegistration(Request $request, string $category): RedirectResponse
    {
        $competition = CompetitionCatalog::find($category);
        abort_unless($competition, 404);
        $user = $this->participant();
        if (! $user) {
            return redirect()->route('login');
        }

        $existing = DB::table('pendaftaran')->where('pengguna_id', $user->id)->where('lomba_id', $competition->id)->first();
        if ($existing && ($existing->status !== 'Terdaftar' || DB::table('karya')->where('pendaftaran_id', $existing->id)->exists())) {
            return back()->with('error', 'Data pendaftaran sudah dikunci setelah karya dikirim atau ditinjau.');
        }

        $data = $request->validate([
            'tim' => ['required', 'in:individu,kelompok'],
            'peserta' => ['required', 'string', 'max:120'],
            'anggota2' => ['nullable', 'string', 'max:120'],
            'anggota3' => ['nullable', 'string', 'max:120'],
            'nomor' => ['nullable', 'string', 'max:30'],
            'asal' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'wa' => ['required', 'string', 'max:20'],
            'setuju' => ['accepted'],
            'kartu' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);
        $phone = preg_replace('/[\s-]/', '', $data['wa']);
        if (! preg_match('/^(\+62|62|0)8[0-9]{7,12}$/', $phone)) {
            return back()->withErrors(['wa' => 'Nomor WhatsApp tidak valid.'])->withInput();
        }

        if (! $existing && ! $competition->open) {
            return back()->with('error', 'Pendaftaran sudah ditutup.');
        }

        $newFile = $request->hasFile('kartu') ? $this->storeFile($request->file('kartu')) : null;
        $oldFile = $existing->file_kartu ?? null;

        try {
            DB::transaction(function () use ($data, $user, $competition, $existing, $newFile, $oldFile, $phone): void {
                $values = [
                    'nama_peserta' => trim($data['peserta']),
                    'tipe_tim' => $data['tim'] === 'kelompok' ? 'Kelompok' : 'Individu',
                    'anggota2' => $data['tim'] === 'kelompok' ? trim($data['anggota2'] ?? '') : '',
                    'anggota3' => $data['tim'] === 'kelompok' ? trim($data['anggota3'] ?? '') : '',
                    'nomor_induk' => trim($data['nomor'] ?? ''),
                    'asal' => trim($data['asal']),
                    'email' => mb_strtolower(trim($data['email'])),
                    'whatsapp' => $phone,
                    'file_kartu' => $newFile ?? $oldFile,
                ];

                if ($existing) {
                    DB::table('pendaftaran')->where('id', $existing->id)->update($values);

                    return;
                }

                DB::table('pendaftaran')->insert($values + [
                    'pengguna_id' => $user->id,
                    'lomba_id' => $competition->id,
                    'tahap' => 'terbuka',
                    'status' => 'Terdaftar',
                    'dibuat_pada' => now(),
                ]);
                DB::table('notifikasi')->insert([
                    'pengguna_id' => $user->id,
                    'lomba_id' => $competition->id,
                    'pesan' => 'Pendaftaran lomba '.$competition->name.' berhasil. Kamu bisa melanjutkan dengan mengunggah poster.',
                    'dibuat_pada' => now(),
                ]);
            });
        } catch (\Throwable $error) {
            if ($newFile) {
                File::delete($this->uploadPath($newFile));
            }
            throw $error;
        }

        if ($newFile && $oldFile) {
            File::delete($this->uploadPath($oldFile));
        }

        return redirect()->route('work.show', $category)->with('success', $existing ? 'Data pendaftaran berhasil diperbarui.' : 'Pendaftaran berhasil. Kamu bisa mengunggah poster sekarang.');
    }

    public function work(string $category): View|RedirectResponse
    {
        $competition = CompetitionCatalog::find($category);
        abort_unless($competition, 404);
        $user = $this->participant();
        if (! $user) {
            return redirect()->route('login', ['next' => route('work.show', $category, false)]);
        }

        $registration = DB::table('pendaftaran as p')
            ->leftJoin('karya as k', 'k.pendaftaran_id', '=', 'p.id')
            ->where('p.pengguna_id', $user->id)
            ->where('p.lomba_id', $competition->id)
            ->select('p.*', 'k.judul', 'k.file_pdf')
            ->first();

        if (! $registration) {
            return redirect()->route('registration.show', $category)->with('error', 'Daftar dulu sebelum mengunggah poster.');
        }

        return view('participant.work', compact('competition', 'registration'));
    }

    public function saveWork(Request $request, string $category): RedirectResponse
    {
        $competition = CompetitionCatalog::find($category);
        abort_unless($competition, 404);
        $user = $this->participant();
        if (! $user) {
            return redirect()->route('login');
        }

        $registration = DB::table('pendaftaran')
            ->where('pengguna_id', $user->id)->where('lomba_id', $competition->id)->first();
        abort_unless($registration, 404, 'Pendaftaran lomba tidak ditemukan.');
        abort_unless($registration->tahap === 'terbuka', 403, 'Pengumpulan karya tidak sedang dibuka.');

        $old = DB::table('karya')->where('pendaftaran_id', $registration->id)->first();
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'poster' => [$old && $old->file_pdf ? 'nullable' : 'required', 'file', 'mimes:'.implode(',', config('kreasiwarga.poster_formats')), 'max:'.config('kreasiwarga.poster_max_kb')],
            'setuju' => ['accepted'],
        ]);

        $newFile = $request->hasFile('poster') ? $this->storeFile($request->file('poster')) : null;
        $oldFile = $old->file_pdf ?? '';

        try {
            DB::transaction(function () use ($data, $registration, $old, $newFile, $oldFile, $user, $competition): void {
            $values = [
                'judul' => trim($data['judul']),
                'file_pdf' => $newFile ?? $oldFile,
                'dikirim_pada' => now(),
            ] + ($newFile ? ['ai_skor' => null, 'ai_jejak' => '', 'ai_status' => 'menunggu', 'perlu_cek_ai' => false] : []);                if ($old) {
            DB::table('karya')->where('id', $old->id)->update($values);
                } else {
                    DB::table('karya')->insert($values + [
                        'pendaftaran_id' => $registration->id,
                        'file_word' => '',
                        'file_kartu' => '',
                        'file_pernyataan' => '',
                    ]);
                }
                DB::table('pendaftaran')->where('id', $registration->id)->update([
                    'tahap' => 'terkirim',
                    'status' => 'Karya terkirim',
                ]);
                DB::table('notifikasi')->insert([
                    'pengguna_id' => $user->id,
                    'lomba_id' => $registration->lomba_id,
                    'pesan' => 'Poster "'.trim($data['judul']).'" berhasil diunggah untuk '.$competition->name.'.',
                    'dibuat_pada' => now(),
                ]);
            });
        } catch (\Throwable $error) {
            if ($newFile) {
                File::delete($this->uploadPath($newFile));
            }
            throw $error;
        }

        if ($newFile && $oldFile) {
            File::delete($this->uploadPath($oldFile));
        }
        
        if ($newFile) {
            $karyaId = DB::table('karya')->where('pendaftaran_id', $registration->id)->value('id');
            CheckPosterWithDetector::dispatchAfterResponse($karyaId, $this->uploadPath($newFile));
        }

        return redirect()->route('submissions')->with('success', 'Poster berhasil diunggah dan tercatat.');
    }

    public function profile(): View|RedirectResponse
    {
        $user = $this->participant();
        if (! $user) {
            return redirect()->route('login');
        }
        $registrations = CompetitionCatalog::registrationsFor((int) $user->id);

        return view('participant.profile', [
            'profile' => $user,
            'stats' => [
                'competitions' => $registrations->count(),
                'works' => $registrations->where('has_work', true)->count(),
                'verified' => $registrations->where('status', 'Diverifikasi')->count(),
            ],
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $this->participant();
        abort_unless($user, 401);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'telepon' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'tempat' => ['nullable', 'string', 'max:80'],
            'tgl' => ['required', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);
        $name = preg_split('/\s+/', trim($data['nama']), 2);
        DB::table('pengguna')->where('id', $user->id)->update([
            'nama_depan' => $name[0],
            'nama_belakang' => $name[1] ?? '',
            'telepon' => preg_replace('/[\s-]/', '', $data['telepon']),
            'gender' => $data['gender'],
            'tempat_lahir' => trim($data['tempat'] ?? ''),
            'tanggal_lahir' => $data['tgl'],
            'alamat' => trim($data['alamat'] ?? ''),
        ]);

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $this->participant();
        abort_unless($user, 401);
        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['password_lama'], $user->password_hash)) {
            return back()->withErrors(['password_lama' => 'Kata sandi saat ini tidak cocok.']);
        }

        DB::table('pengguna')->where('id', $user->id)->update(['password_hash' => Hash::make($data['password_baru'])]);

        return redirect()->route('profile')->with('success', 'Kata sandi berhasil diubah.');
    }

    public function deleteRegistration(Request $request, int $registration): RedirectResponse
    {
        $user = $this->participant();
        abort_unless($user, 401);
        $row = DB::table('pendaftaran')->where('id', $registration)->where('pengguna_id', $user->id)->first();
        abort_unless($row, 404);
        abort_if($row->tahap === 'terkirim' || $row->status !== 'Terdaftar' || DB::table('karya')->where('pendaftaran_id', $row->id)->exists(), 403, 'Pendaftaran tidak bisa dihapus karena karya telah dikirim atau ditinjau.');

        if ($row->file_kartu) {
            File::delete($this->uploadPath($row->file_kartu));
        }
        DB::table('pendaftaran')->where('id', $row->id)->delete();

        return redirect()->route('my-competitions')->with('success', 'Pendaftaran berhasil dihapus.');
    }

    public function downloadFile(int $registration, string $type): BinaryFileResponse
    {
        $user = $this->participant();
        abort_unless($user || session()->has('admin_id'), 401);
        $row = DB::table('pendaftaran as p')
            ->leftJoin('karya as k', 'k.pendaftaran_id', '=', 'p.id')
            ->where('p.id', $registration)
            ->when(! session()->has('admin_id'), fn ($query) => $query->where('p.pengguna_id', $user->id))
            ->select('p.nama_peserta', 'p.file_kartu', 'k.file_pdf', 'k.file_word', 'k.file_pernyataan', 'k.file_kartu as karya_kartu')
            ->first();
        abort_unless($row, 404);
        $columns = [
            'pdf' => $row->file_pdf,
            'poster' => $row->file_pdf,
            'word' => $row->file_word,
            'pernyataan' => $row->file_pernyataan,
            'kartu' => $row->file_kartu ?: $row->karya_kartu,
        ];
        abort_unless(isset($columns[$type]) && $columns[$type], 404);
        $path = $this->uploadPath($columns[$type]);
        abort_unless(is_file($path), 404);

        return response()->file($path, ['X-Content-Type-Options' => 'nosniff']);
    }

    public function downloadAll(): BinaryFileResponse|RedirectResponse
    {
        $user = $this->participant();
        if (! $user) {
            return redirect()->route('login');
        }
        abort_unless(class_exists(\ZipArchive::class), 500, 'Ekstensi PHP zip diperlukan untuk mengunduh semua berkas.');

        $rows = DB::table('pendaftaran as p')
            ->leftJoin('karya as k', 'k.pendaftaran_id', '=', 'p.id')
            ->where('p.pengguna_id', $user->id)
            ->select('p.id', 'p.file_kartu', 'k.file_pdf', 'k.file_word', 'k.file_kartu as karya_file_kartu', 'k.file_pernyataan')
            ->get();
        $tmp = tempnam(sys_get_temp_dir(), 'kreasiwarga-');
        $zip = new \ZipArchive;
        if ($zip->open($tmp, \ZipArchive::OVERWRITE) !== true) {
            @unlink($tmp);
            abort(500, 'Arsip berkas tidak dapat dibuat.');
        }

        foreach ($rows as $row) {
            foreach ([
                'karya' => $row->file_pdf,
                'naskah' => $row->file_word,
                'pernyataan' => $row->file_pernyataan,
                'kartu' => $row->file_kartu ?: $row->karya_file_kartu,
            ] as $label => $name) {
                $path = $name ? $this->uploadPath($name) : '';
                if ($path && is_file($path)) {
                    $zip->addFile($path, $row->id.'-'.$label.'.'.pathinfo($name, PATHINFO_EXTENSION));
                }
            }
        }
        $zip->close();

        return response()->download($tmp, 'berkas-pendaftaran.zip')->deleteFileAfterSend(true);
    }

    private function storeFile(UploadedFile $file): string
    {
        $directory = config('kreasiwarga.upload_path');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0700, true);
        }
        abort_unless(File::isWritable($directory), 500, 'Folder penyimpanan berkas tidak dapat ditulis.');
        $name = bin2hex(random_bytes(16)).'.'.strtolower($file->getClientOriginalExtension());
        $file->move($directory, $name);

        return $name;
    }
}
