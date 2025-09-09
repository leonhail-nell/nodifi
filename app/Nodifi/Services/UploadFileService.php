<?php

namespace App\Nodifi\Services;

use App\Models\Application\Application;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UploadFileService extends Service
{
    /** Max Size of Storage in Bytes */
    public const MAX_SIZE = 20 * 1024 * 1024;

    protected $name = 'upload';

    public function runService()
    {
        $this->validate();

        $application = Application::firstWhere('guid', $this->data('application'));
        $prefix = $this->data('prefix');
        $files = $this->data('files');

        abort_unless($application->accessible('update', static::$request->user()), Response::HTTP_FORBIDDEN);

        $this->responseData = [
            'message' => 'Successfully uploaded the files.',
            'files' => collect($files)
                ->map(function (UploadedFile $file) use ($prefix, $application) {
                    return Storage::putFileAs($application->file_path, $file, "{$prefix}_{$file->getClientOriginalName()}");
                })
                ->filter()
                ->map(fn ($path) => basename($path))
                ->values()
                ->toArray(),
        ];
    }

    protected function validate(): array
    {
        $validator = Validator::make($this->data(), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'prefix' => [
                'required',
                'string',
            ],
            'files' => [
                'required',
                'array',
            ],
            'files.*' => [
                'required',
                'mimetypes:image/jpeg,application/pdf,image/png,application/xml,xml',
            ],
        ]);

        $validator->after(function ($validator) {
            $application = $validator->validated()['application'] ?? null;
            $prefix = $validator->validated()['prefix'] ?? null;
            $files = $validator->validated()['files'] ?? [];

            if (! $this->validateApplicationStorage($application, $files, $prefix)) {
                $validator->errors()->add('files', vsprintf('Cannot upload more than %s', [
                    $this->bytesToHuman($this->availableStorage($application, $prefix)),
                ]));
            }
        });

        return $validator->validate();
    }

    protected function getApplicationUploadCurrentStorageSize(string $application): int
    {
        return collect(Storage::allFiles(Application::make(['guid' => $application])->file_path))->sum(function ($filePath) {
            return Storage::size($filePath);
        });
    }

    /**
     * Convert byte to human readable size.
     */
    private function bytesToHuman($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return sprintf('%s %s', round($bytes, 2), $units[$i] ?? null);
    }

    /**
     * @param  \Illuminate\Http\UploadedFile[]  $files
     */
    private function validateApplicationStorage(?string $application, array $files, ?string $prefix): bool
    {
        if (is_null($application)) {
            return false;
        }

        return $this->availableStorage($application, $prefix) >= collect($files)->sum->getSize();
    }

    private function availableStorage(?string $application, ?string $prefix): int
    {
        if (is_null($application) || is_null($prefix)) {
            return 0;
        }

        return static::MAX_SIZE - $this->getApplicationUploadCurrentStorageSize($application);
    }
}
