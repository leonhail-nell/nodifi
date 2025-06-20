<?php

declare(strict_types=1);

namespace App\BankStatements\Actions;

use App\BankStatements\Jobs\UploadBankStatementsFilesToBox;
use App\Models\Application\BankStatementCallback;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class StoreBankStatementsFiles
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \Illuminate\Http\UploadedFile>  $files
     */
    public function __invoke(
        BankStatementCallback $callback,
        Collection $files,
    ): void {
        Storage::makeDirectory($callback->storageDirectory());

        $files->each(function ($file) use ($callback) {
            Log::info('Saving bank statements file to disk.', [
                'path' => $callback->storageDirectory(),
                'filename' => $file->getFilename(),
                'originalFilename' => $file->getClientOriginalName(),
                'filesize' => $file->getSize(),
            ]);

            Storage::putFileAs($callback->storageDirectory(), $file, $file->getClientOriginalName());
        });

        if ($files->isNotEmpty()) {
            Log::info('Dispatching job to upload files to Box.');

            UploadBankStatementsFilesToBox::dispatch($callback);
        }
    }
}
