<?php

namespace App\Http\Controllers;

use App\Models\Lomba;
use App\Models\Rt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LombaController extends Controller
{
    public function index(): View
    {
        return view('panitia.lomba.index', [
            'lombas' => Lomba::with('pembuat')
                ->withCount('karya')
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('panitia.lomba.create', [
            'rts' => Rt::where('aktif', true)->orderBy('kode')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLomba($request);

        DB::transaction(function () use ($validated): void {
            $lomba = Lomba::create([
                'slug' => Str::slug($validated['nama']).'-'.Str::lower(Str::random(6)),
                'nama' => $validated['nama'],
                'tagline' => $validated['tagline'] ?? null,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'kategori' => $validated['kategori'] ?? null,
                'gambar' => $validated['gambar'] ?? null,
                'buka_pendaftaran' => $validated['buka_pendaftaran'] ?? null,
                'batas_pendaftaran' => $validated['batas_pendaftaran'],
                'cakupan' => $validated['cakupan'],
                'ketentuan' => $validated['ketentuan'] ?? [],
                'status' => $validated['status'],
                'dibuat_oleh' => Auth::id(),
            ]);

            $lomba->rts()->sync(
                $validated['cakupan'] === 'rt'
                    ? ($validated['rt_ids'] ?? [])
                    : []
            );
        });

        return redirect()
            ->route('panitia.lomba.index')
            ->with('success', 'Lomba berhasil ditambahkan.');
    }

    public function edit(Lomba $lomba): View
    {
        $this->authorizeOwner($lomba);

        return view('panitia.lomba.edit', [
            'lomba' => $lomba->load('rts'),
            'rts' => Rt::where('aktif', true)->orderBy('kode')->get(),
        ]);
    }

    public function update(Request $request, Lomba $lomba): RedirectResponse
    {
        $this->authorizeOwner($lomba);

        $validated = $this->validateLomba($request);

        DB::transaction(function () use ($validated, $lomba): void {
            $lomba->update([
                'nama' => $validated['nama'],
                'slug' => Str::slug($validated['nama']).'-'.Str::lower(Str::random(6)),
                'tagline' => $validated['tagline'] ?? null,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'kategori' => $validated['kategori'] ?? null,
                'gambar' => $validated['gambar'] ?? null,
                'buka_pendaftaran' => $validated['buka_pendaftaran'] ?? null,
                'batas_pendaftaran' => $validated['batas_pendaftaran'],
                'cakupan' => $validated['cakupan'],
                'ketentuan' => $validated['ketentuan'] ?? [],
                'status' => $validated['status'],
            ]);

            $lomba->rts()->sync(
                $validated['cakupan'] === 'rt'
                    ? ($validated['rt_ids'] ?? [])
                    : []
            );
        });

        return redirect()
            ->route('panitia.lomba.index')
            ->with('success', 'Lomba berhasil diperbarui.');
    }

    public function destroy(Lomba $lomba): RedirectResponse
    {
        $this->authorizeOwner($lomba);

        if ($lomba->karya()->exists()) {
            return back()->with(
                'error',
                'Lomba tidak dapat dihapus karena sudah memiliki karya peserta.'
            );
        }

        $lomba->delete();

        return redirect()
            ->route('panitia.lomba.index')
            ->with('success', 'Lomba berhasil dihapus.');
    }

    private function authorizeOwner(Lomba $lomba): void
    {
        abort_unless(
            $lomba->dibuat_oleh === Auth::id(),
            403,
            'Lu hanya dapat mengubah lomba yang lu buat sendiri.'
        );
    }


    private function validateLomba(Request $request): array
    {
        $request->merge([
            'ketentuan' => collect(
                preg_split('/\r\n|\r|\n/', $request->input('ketentuan_text', ''))
            )
                ->map(fn ($item) => trim($item))
                ->filter()
                ->values()
                ->all(),
        ]);

        return $request->validate([
            'nama' => ['required', 'string', 'max:200'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'buka_pendaftaran' => ['nullable', 'date'],
            'batas_pendaftaran' => ['required', 'date', 'after_or_equal:buka_pendaftaran'],
            'cakupan' => ['required', 'in:semua,rt'],
            'rt_ids' => ['nullable', 'array'],
            'rt_ids.*' => ['integer', 'exists:rts,id'],
            'ketentuan' => ['nullable', 'array'],
            'ketentuan.*' => ['string', 'max:1000'],
            'status' => ['required', 'in:aktif,draft,selesai'],
        ]);
    }

}
