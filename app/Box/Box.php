<?php

declare(strict_types=1);

namespace App\Box;

use App\Box\DataTransferObjects\File;
use App\Box\DataTransferObjects\Folder;
use App\Box\DataTransferObjects\SignRequest;
use App\Box\Requests\CreateFolder;
use App\Box\Requests\CreateSignRequest;
use App\Box\Requests\DownscopeTokenRequest;
use App\Box\Requests\ListItemsInFolderRequest;
use App\Box\Requests\ResendSignRequest;
use App\Box\Requests\TokenRequest;
use App\Box\Requests\UploadFile;
use App\Documents\Exceptions\DocumentGenerationFailed;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

class Box
{
    public function token(): ?string
    {
        return rescue(
            fn () => retry(3, fn () => TokenRequest::make()->send()->throw()->dto()),
            report: fn (Throwable $e) => Log::error('Unable to retrieve Box token - {exception}', [
                'exception' => $e->getMessage(),
            ])
        );
    }

    public function scopedToken(string $folderId = '', array $scopes = []): ?string
    {
        if (empty($folderId) && empty($scopes)) {
            return $this->token();
        }

        return rescue(
            fn () => retry(3, fn () => DownscopeTokenRequest::make($this->token(), $folderId, $scopes)->send()->throw()->dto()),
            report: fn (Throwable $e) => Log::error('Unable to downscope token using folder id `{folder}` and scope `{scope}` - {exception}', [
                'folder' => $folderId,
                'scope' => collect($scopes)->map->value->implode(' '),
                'exception' => $e->getMessage(),
            ])
        );
    }

    public function createFolder(string $folderName, int $parentFolderId): ?Folder
    {
        return rescue(
            fn () => CreateFolder::make($folderName = $this->sanitiseFolderName($folderName), $parentFolderId)->send()->dto(),
            report: fn (Throwable $e) => Log::error('Unable to create Box folder `{folder}` in `{parent}` - {exception}', [
                'folder' => $folderName,
                'parent' => $parentFolderId,
                'exception' => $e->getMessage(),
            ])
        );
    }

    /**
     * Takes a path and creates the nested folder structure.
     *
     * Handles failures if the folder already exists and will return the folder information of
     * the last folder created.
     *
     * For example given the path, 'test/nested/folder' you should expect to always receive the folder
     * information of 'folder'
     *
     * If the Box API returns a 409 with `item_name_in_use` we assume the folder already exists and proceed
     * with creating the next folder.
     */
    public function createNestedFolder(string $path, int $initialParentFolderId): Folder
    {
        throw_if(
            in_array($path, ['/', ''], strict: true),
            new InvalidArgumentException('Cannot create nested folder from empty path'),
        );

        return Str::of($path)
            ->explode('/')
            ->reduce(
                callback: fn (Folder|int $parentFolderId, string $folderName) => new CreateFolder(
                    name: $this->sanitiseFolderName($folderName),
                    parentFolderId: $parentFolderId instanceof Folder ? $parentFolderId->id : $parentFolderId
                )
                    ->send()
                    ->throw()
                    ->dto(),
                initial: $initialParentFolderId
            );
    }

    public function uploadFromStorage(
        string $path,
        int $destinationFolderId,
        ?string $disk = null,
        ?string $destinationFilename = null,
    ): ?File {
        return rescue(
            fn () => UploadFile::make(
                $destinationFilename ?: basename($path),
                Storage::disk($disk)->get($path),
                $destinationFolderId
            )->send()->dto(),
            null,
            fn (Throwable $e) => Log::error('Unable to upload file `{file}` to Box folder `{folder}` - {exception}', [
                'file' => $path,
                'folder' => $destinationFolderId,
                'exception' => $e->getMessage(),
            ])
        );
    }

    public function uploadFromContent(
        string $filename,
        string $content,
        int $destinationFolderId,
    ): ?File {
        return rescue(
            fn () => UploadFile::make(
                $filename,
                $content,
                $destinationFolderId
            )->send()->dto(),
            null,
            fn (Throwable $e) => throw DocumentGenerationFailed::unableToUploadToBox(
                $filename,
                $destinationFolderId,
                $e->getMessage(),
            ),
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

    public function createSignRequest(
        array|string $email,
        array $fileIds,
        int $destinationFolderId,
        array $recipients,
        ?string $externalId = null,
    ): ?SignRequest {
        return rescue(
            fn () => (new CreateSignRequest(
                email: $email,
                fileIds: $fileIds,
                destinationFolderId: $destinationFolderId,
                recipients: $recipients,
                externalId: $externalId,
            ))->send()->dto(),
            null,
            fn (Throwable $e) => Log::error('Unable to create sign request for files `{fileIds}` to `{email}', [
                'fileIds' => implode(',', $fileIds),
                'email' => $email,
                'exception' => $e->getMessage(),
            ])
        );
    }

    public function resendSignRequest(string $signRequestId): ?array
    {
        return rescue(
            fn () => ResendSignRequest::make($signRequestId)->send()->json(),
            null,
            fn (Throwable $e) => Log::error('Unable to resend sign request for `{signRequestId}`', [
                'signRequestId' => $signRequestId,
                'exception' => $e->getMessage(),
            ])
        );
    }

    private function sanitiseFolderName(string $title): string
    {
        return Str::of($title)
            ->replaceMatches('/[[:cntrl:]]/', '-')
            ->replaceMatches('/[\/\\\\]/', '-')
            ->replaceMatches('/[\x{10000}-\x{10FFFF}]/u', '-')
            ->trim()
            ->replaceMatches('/^\.+$/', '-')
            ->value();
    }
}
