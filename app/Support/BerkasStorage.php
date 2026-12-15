<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BerkasStorage
{
    public function store(UploadedFile $file, string $folder): string
    {
        abort_unless(in_array($folder, ['poster', 'foto', 'cover'], true), 404);

        $name = bin2hex(random_bytes(16)).'.'.strtolower($file->getClientOriginalExtension());
        $directory = $this->basePath().DIRECTORY_SEPARATOR.$folder;
        File::ensureDirectoryExists($directory);
        $file->move($directory, $name);

        return $folder.'/'.$name;
    }

    public function delete(string $relativePath): void
    {
        File::delete($this->absolutePath($relativePath));
    }

    public function stream(string $relativePath): BinaryFileResponse
    {
        $path = $this->absolutePath($relativePath);
        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function absolutePath(string $relativePath): string
    {
        abort_unless(preg_match(
            '#^(poster|foto|cover)/[a-f0-9]{32}\.(jpg|jpeg|png|webp)$#i',
            $relativePath,
        ), 404);

        $folder = explode('/', $relativePath, 2)[0];
        $name = basename($relativePath);

        return $this->basePath().DIRECTORY_SEPARATOR.$folder.DIRECTORY_SEPARATOR.$name;
    }

    private function basePath(): string
    {
        return (string) config('kreasiwarga.upload_path');
    }
}