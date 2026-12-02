<?php

namespace App\Services;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileStorageService
{
    private function validateType(string $type): void
    {
        if (!in_array($type, ['public', 'private'], true)) {
            throw new \InvalidArgumentException(
                'Jenis penyimpanan harus public atau private.'
            );
        }
    }

    private function validatePath(string $path): string
    {
        $path = trim($path);

        if (
            $path === '' ||
            str_contains($path, "\0") ||
            str_contains($path, '\\') ||
            str_starts_with($path, '/') ||
            preg_match('/^[A-Za-z]:/', $path)
        ) {
            throw new \InvalidArgumentException('Path file tidak valid.');
        }

        foreach (explode('/', $path) as $segment) {
            if (in_array($segment, ['', '.', '..'], true)) {
                throw new \InvalidArgumentException('Path file tidak valid.');
            }
        }

        return $path;
    }

    private function validateDirectory(string $directory, string $type): string
    {
        $this->validateType($type);
        $directory = $this->validatePath($directory);

        $allowed = $type === 'public'
            ? ['foto-barang']
            : ['foto-laporan-kehilangan', 'bukti-klaim'];

        foreach ($allowed as $item) {
            if (
                $directory === $item ||
                Str::startsWith($directory, $item . '/')
            ) {
                return $directory;
            }
        }

        throw new \InvalidArgumentException(
            'Direktori tidak sesuai dengan jenis penyimpanan.'
        );
    }

    private function validateStoragePath(string $path, string $type): string
    {
        $this->validateType($type);
        $path = $this->validatePath($path);

        $allowed = $type === 'public'
            ? ['foto-barang']
            : ['foto-laporan-kehilangan', 'bukti-klaim'];

        foreach ($allowed as $directory) {
            if (Str::startsWith($path, $directory . '/')) {
                return $path;
            }
        }

        throw new \InvalidArgumentException(
            'Path file tidak sesuai dengan jenis penyimpanan.'
        );
    }

    private function configuredDisk(string $type): string
    {
        $this->validateType($type);

        return $type === 'public' ? 'public' : 'local';
    }

    private function storageDisk(string $type): FilesystemAdapter
    {
        return Storage::disk($this->configuredDisk($type));
    }

    public function store(
        UploadedFile $file,
        string $directory,
        string $type
    ): string|false {
        $directory = $this->validateDirectory($directory, $type);

        return $file->store($directory, $this->configuredDisk($type));
    }

    public function disk(string $path, string $type): string
    {
        $this->validateStoragePath($path, $type);

        return $this->configuredDisk($type);
    }

    public function exists(string $path, string $type): bool
    {
        $this->validateStoragePath($path, $type);

        return $this->storageDisk($type)->exists($path);
    }

    public function delete(string $path, string $type): bool
    {
        $this->validateStoragePath($path, $type);

        return $this->storageDisk($type)->delete($path);
    }

    public function url(string $path): string
    {
        $this->validateStoragePath($path, 'public');

        return $this->storageDisk('public')->url($path);
    }

    public function response(string $path, string $type): StreamedResponse
    {
        if ($type !== 'private') {
            throw new \InvalidArgumentException(
                'Metode response hanya boleh digunakan untuk file privat.'
            );
        }

        $this->validateStoragePath($path, 'private');

        return $this->storageDisk('private')->response($path);
    }

    public function download(string $path, string $type): StreamedResponse
    {
        if ($type !== 'private') {
            throw new \InvalidArgumentException(
                'Metode download hanya boleh digunakan untuk file privat.'
            );
        }

        $this->validateStoragePath($path, 'private');

        return $this->storageDisk('private')->download($path);
    }

    public function deleteDirectoryForReset(
        string $directory,
        string $type
    ): void {
        $this->validateType($type);
        $directory = $this->validatePath($directory);

        $allowed = $type === 'public'
            ? ['foto-barang']
            : ['foto-laporan-kehilangan', 'bukti-klaim'];

        if (!in_array($directory, $allowed, true)) {
            throw new \InvalidArgumentException(
                'Direktori reset tidak diizinkan.'
            );
        }

        $this->storageDisk($type)->deleteDirectory($directory);
    }
}
