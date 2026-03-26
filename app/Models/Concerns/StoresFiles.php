<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

trait StoresFiles
{
    public function storeFile(
        UploadedFile|File $file,
        string $name = '',
    ): string|false {
        Storage::makeDirectory($this->storageDirectory());

        $originalName = $file instanceof UploadedFile
            ? $file->getClientOriginalName()
            : $file->getFilename();

        $storageName = Str::trim(Str::remove(['/', '\\'], $name)) ?: $originalName;
        $uniqueName = $this->resolveUniqueFilename($storageName);

        Log::info('Saving file to disk for eloquent model.', [
            'model' => static::class,
            'path' => $this->storageDirectory(),
            'filename' => $file->getFilename(),
            'originalFilename' => $originalName,
            'storageName' => $uniqueName,
            'filesize' => $file->getSize(),
        ]);

        return Storage::putFileAs($this->storageDirectory(), $file, $uniqueName);
    }

    public function storeContent(
        string $content,
        string $name,
    ): string|false {
        Storage::makeDirectory($this->storageDirectory());

        $storageName = Str::trim(Str::remove(['/', '\\'], $name));
        $uniqueName = $this->resolveUniqueFilename($storageName);
        $path = "{$this->storageDirectory()}/{$uniqueName}";

        Log::info('Saving file to disk for eloquent model.', [
            'model' => static::class,
            'name' => $name,
            'storedName' => $uniqueName,
            'path' => $path,
            'filesize' => strlen($content),
        ]);

        $result = Storage::put($path, $content);

        return $result ? $path : false;
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, string>
     */
    public function getFiles(): Collection
    {
        return collect(Storage::files($this->storageDirectory()))
            ->sortByDesc(Storage::lastModified(...))
            ->values();
    }

    public function getFile(): ?string
    {
        return $this
            ->getFiles()
            ->first();
    }

    private function resolveUniqueFilename(string $filename): string
    {
        $directory = $this->storageDirectory();

        if (! Storage::exists("{$directory}/{$filename}")) {
            return $filename;
        }

        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $name = pathinfo($filename, PATHINFO_FILENAME);

        return retry(100, function (int $attempt) use ($directory, $name, $extension) {
            $candidate = filled($extension) ? "{$name} ({$attempt}).{$extension}" : "{$name} ({$attempt})";

            if (Storage::exists("{$directory}/{$candidate}")) {
                throw new RuntimeException("Filename collision: {$candidate}");
            }

            return $candidate;
        });
    }

    private function storageDirectory(): string
    {
        throw_if(
            is_null($this->getKey()),
            new RuntimeException('A model must be persisted to resolve a storage directory.'),
        );

        return vsprintf('/%s/%s', [
            Str::plural(Str::kebab(class_basename(static::class))),
            $this->getKey(),
        ]);
    }
}
