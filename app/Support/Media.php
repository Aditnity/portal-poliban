<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    public static function disk(): Filesystem
    {
        return Storage::disk(config('portal.media.disk'));
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//', '/'])) {
            return $path;
        }

        return static::disk()->url($path);
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $base = trim((string) config('portal.media.directory', 'portal'), '/');

        $path = $file->store($base.'/'.trim($directory, '/'), config('portal.media.disk'));

        if ($path === false) {
            throw new \RuntimeException('Berkas gagal disimpan ke media penyimpanan.');
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['http://', 'https://', '//', '/'])) {
            return;
        }

        static::disk()->delete($path);
    }
}
