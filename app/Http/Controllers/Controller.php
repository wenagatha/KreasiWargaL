<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

abstract class Controller
{
    /**
     * Peserta yang sedang masuk (sesi `uid`), atau null.
     */
    protected function participant(): ?object
    {
        $id = session('uid');

        return $id ? DB::table('pengguna')->where('id', $id)->where('role', 'peserta')->first() : null;
    }

    /**
     * Jalur berkas unggahan di folder penyimpanan (hanya nama berkas acak yang valid).
     */
    protected function uploadPath(string $filename): string
    {
        abort_unless(preg_match('/^[a-f0-9]{32}\.(pdf|doc|docx|jpg|jpeg|png)$/i', basename($filename)), 404);

        return config('kreasiwarga.upload_path').DIRECTORY_SEPARATOR.basename($filename);
    }
}
