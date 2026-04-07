<?php

declare(strict_types=1);

namespace App\DocumentCollection\Jobs;

use App\Box\Box;
use App\Box\Jobs\CreateFoldersForApplication;
use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionFile;
use App\Models\Application\Person;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class UploadDocumentCollectionFileToBox implements ShouldQueue
{
    use Queueable;

    // If this job fails, it may be because Box folders are already being
    // created and therefore we have encountered a directory lock. If
    // so, we want to wait a bit before trying again.
    public $backoff = 10;

    public function __construct(
        private DocumentCollectionFile $file,
    ) {}

    public function __invoke(
        Box $box,
    ) {
        Log::info('Uploading document collection file to Box.', [
            'documentCollectionRequestId' => $this->file->documentCollectionRequest?->id,
            'documentCollectionFileId' => $this->file->id,
        ]);

        $subject = $this->file->person ?: $this->file->business;

        $application = $this->file->documentCollectionRequest?->application;

        $file = $this->file->getFile();

        throw_if(
            condition: is_null($subject) || is_null($application),
            exception: new RuntimeException('Cannot upload file to Box as document collection file record does not have an attached subject.'),
        );

        throw_if(
            condition: is_null($file),
            exception: new RuntimeException('Cannot upload file to Box as document collection file record does not have an attached file.'),
        );

        $content = Storage::get($file);

        throw_if(
            condition: is_null($content),
            exception: new RuntimeException('Cannot upload file to Box as the attached file was unable to be found on disk.'),
        );

        $folder = $this->createFolders(
            $application,
            $box,
        );

        $filename = $this->createFilename(
            $subject,
            $file,
        );

        Log::info('Uploading file to Box.', [
            'file' => $file,
            'filename' => $filename,
            'destinationFolderId' => $folder,
        ]);

        $fileId = rescue(fn () => $box->uploadFromContent(
            filename: $filename,
            content: $content,
            destinationFolderId: $folder,
        ))?->id;

        throw_unless(
            filled($fileId),
            new RuntimeException('The file was unable to be uploaded to Box.')
        );

        Log::info('Uploaded file.', [
            'fileId' => $fileId,
        ]);

        $this->file->update([
            'box_id' => $fileId,
        ]);
    }

    private function createFolders(
        Application $application,
        Box $box,
    ): int {
        retry(
            [100, 500, 1500],
            fn () => CreateFoldersForApplication::dispatchSync($application)
        );

        throw_unless(
            $applicationFolder = $application->refresh()->box?->folder,
            new InvalidArgumentException('The provided document collection request does not have an application Box folder.'),
        );

        $documentCollectionFolder = $box->createFolder(
            folderName: 'Document Collection',
            parentFolderId: $applicationFolder,
        )?->id;

        throw_unless(
            $documentCollectionFolder,
            new InvalidArgumentException('The provided document collection request does not have a document collection Box folder.'),
        );

        return $documentCollectionFolder;
    }

    private function createFilename(
        Person|Business $subject,
        string $file,
    ): string {
        $extension = pathinfo($file, PATHINFO_EXTENSION);

        $name = $this->file->type !== DocumentType::Custom
            ? $this->file->type->value
            : Str::of($this->file->custom_name)
                ->lower()
                ->replace('-', ' ')
                ->squish()
                ->toString();

        return Str::of($subject->display_name)
            ->append(' ')
            ->append($name)
            ->append('-')
            ->append(now()->format('YmdHis'))
            ->append(filled($extension) ? ".{$extension}" : '')
            ->remove(['\\', '/', '<', '>', ':', '`', ','])
            ->kebab()
            ->toString();
    }
}
