<?php

namespace App\Nodifi\Services;

use App\Models\Application\Application;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RetrieveFileService extends Service
{
    protected $name = 'retrieve';

    public function runService()
    {
        $this->validate();

        $application = Application::firstWhere('guid', $this->data('application'));

        abort_unless($application->accessible('read', static::$request->user()), Response::HTTP_FORBIDDEN);

        $this->responseData = [
            'message' => 'Successfully retrieved the files.',
            'files' => collect(Storage::files($application->file_path))
                ->map(fn ($path) => basename($path))
                ->filter(fn ($path) => Str::startsWith(basename($path), $this->data('prefix')))
                ->values()
                ->toArray(),
        ];
    }

    protected function validate(): array
    {
        return Validator::validate($this->data(), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'prefix' => [
                'required',
                'string',
            ],
        ]);
    }
}
