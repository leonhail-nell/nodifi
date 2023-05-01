<?php

declare(strict_types=1);

namespace App\Box;

use App\Box\DataTransferObjects\Folder;
use App\Box\Requests\CreateFolder;
use App\Box\Requests\ListItemsInFolderRequest;
use App\Box\Requests\TokenRequest;
use App\Box\Requests\UploadFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class Box
{
    public function token(): ?string
    {
        return rescue(
            fn () => TokenRequest::make()->send()->dto(),
            report: fn (Throwable $e) => Log::error('Unable to retrieve Box token - {exception}', [
                'exception' => $e->getMessage(),
            ])
        );
    }

    public function createFolder(string $folderName, int $parentFolderId): ?Folder
    {
        return rescue(
            fn () => CreateFolder::make($folderName, $parentFolderId)->send()->dto(),
            report: fn (Throwable $e) => Log::error('Unable to create Box folder `{folder}` in `{parent}` - {exception}', [
                'folder' => $folderName,
                'parent' => $parentFolderId,
                'exception' => $e->getMessage(),
            ])
        );
    }

    public function uploadFromStorage(
        string $path,
        int $destinationFolderId,
        string $disk = null,
        ?string $destinationFilename = null
    ): bool {
        return rescue(
            fn () => UploadFile::make(
                $destinationFilename ?: basename($path),
                Storage::disk($disk)->get($path),
                $destinationFolderId
            )->send()->successful(),
            false,
            fn (Throwable $e) => Log::error('Unable to upload file `{file}` to Box folder `{folder}` - {exception}', [
                'file' => $path,
                'folder' => $destinationFolderId,
                'exception' => $e->getMessage(),
            ])
        );
    }

    public function getFilesInFolder(int $folderId): Collection
    {
        return rescue(
            fn () => ListItemsInFolderRequest::make($folderId)->send()->dto(),
            collect(),
            fn (Throwable $e) => Log::error('Unable to list files in Box folder `{folder}` - {exception}', [
                'folder' => $folderId,
                'exception' => $e->getMessage(),
            ])
        );
    }
}
