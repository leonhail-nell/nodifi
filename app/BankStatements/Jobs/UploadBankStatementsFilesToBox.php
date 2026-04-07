<?php

declare(strict_types=1);

namespace App\BankStatements\Jobs;

use App\Box\Box;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\BankStatementCallback;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class UploadBankStatementsFilesToBox implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private BankStatementCallback $callback,
    ) {}

    public function __invoke(
        Box $box,
    ): void {
        $application = $this->application();

        if (is_null($application)) {
            return;
        }

        $folder = $this->createFolders($application, $box);

        $files = collect(Storage::files($this->callback->storageDirectory()));

        $files->each(function ($file) use ($folder, $box) {
            Log::info('Uploading bank statement callback file to Box.', [
                'filename' => $file,
                'filesize' => Storage::size($file),
            ]);

            rescue(fn () => $box->uploadFromContent(
                filename: Str::afterLast($file, '/'),
                content: Storage::get($file) ?? throw new RuntimeException('Failed to retrieve file.'),
                destinationFolderId: $folder,
            ));
        });
    }

    private function application(): ?Application
    {
        return tap($this->callback->bankStatementRequest?->application, function ($application) {
            if (is_null($application)) {
                Log::warning("Cannot upload files to box as callback `{$this->callback->id}` has no attached application.");
            }
        });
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
            filled($applicationFolder = $application->refresh()->box?->folder),
            new InvalidArgumentException('The provided bank statements callback does not have an application Box folder.'),
        );

        $bankStatementsFolder = $box->createFolder(
            folderName: 'Bank Statements',
            parentFolderId: $applicationFolder,
        )?->id;

        throw_unless(
            filled($bankStatementsFolder),
            new InvalidArgumentException('The provided bank statements callback does not have a bank statements Box folder.'),
        );

        $callbackFolder = $box->createFolder(
            folderName: $this->callback->title,
            parentFolderId: $bankStatementsFolder,
        )?->id;

        throw_unless(
            filled($callbackFolder),
            new InvalidArgumentException('The provided bank statements callback does not have a Box folder.'),
        );

        return $callbackFolder;
    }
}
