<?php

declare(strict_types=1);

namespace App\Lenders\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Encryption\Encrypter;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Sammyjo20\Saloon\Http\SaloonRequest;

abstract class LenderRequest extends SaloonRequest
{
    protected Application $application;

    protected Encrypter $encrypter;

    protected FilesystemAdapter $filesystem;

    public function __construct(
        protected LenderSubmission $submission
    ) {
        $this->application = $this->submission->application;

        $this->validate();

        $this->encrypter = App::make(Encrypter::class);
        $this->filesystem = Storage::disk();
    }

    abstract protected function payload(): array;

    public function boot(SaloonRequest $request): void
    {
        $localIdentifier = Str::of(static::class)->classBasename()->snake()->toString();
        $request->addHeader('Nodifi-Request', "application:submission:{$localIdentifier}:{$this->submission->external_identifier}");

        if ($this instanceof ShouldTraceRequest) {
            [$payload, $contentType] = match (true) {
                ! is_null($body = $request->getConfig('body')) => [$body, $request->getHeader('content-type')],
                ! is_null($json = $request->getConfig('json')) => [json_encode($json), 'application/json'],
                default => null,
            };

            $extension = match ($contentType) {
                'text/xml', 'application/xml' => 'xml',
                'application/json' => 'json',
                default => 'txt'
            };

            $this->filesystem->put(
                "traces/{$this->submission->external_identifier}/submission-{$localIdentifier}-request.{$extension}",
                $this->encrypter->encryptString($payload),
            );
        }
    }

    protected function rules(): array
    {
        return [];
    }

    public function defaultData(): array
    {
        return $this->payload();
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validate(): void
    {
        Validator::validate($this->payload(), $this->rules());
    }
}
