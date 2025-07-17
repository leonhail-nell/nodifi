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

        Log::info('Saving file to disk for eloquent model.', [
            'model' => static::class,
            'path' => $this->storageDirectory(),
            'filename' => $file->getFilename(),
            'originalFilename' => $originalName,
            'storageName' => $storageName,
            'filesize' => $file->getSize(),
        ]);

        return Storage::putFileAs($this->storageDirectory(), $file, $storageName);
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

    private function storageDirectory(): string
    {
        throw_if(
            (! method_exists($this, 'getKey')) || is_null($this->getKey()),
            new RuntimeException('A model must be persisted to resolve a storage directory.'),
        );

        return vsprintf('/%s/%s', [
            Str::plural(Str::kebab(class_basename(static::class))),
            $this->getKey(),
        ]);
    }
}
