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
use Illuminate\Validation\ValidationException;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;
use Saloon\Repositories\Body\JsonBodyRepository;
use Saloon\Traits\Request\HasConnector;

abstract class LenderRequest extends Request
{
    use HasConnector;

    protected Application $application;

    protected Encrypter $encrypter;

    protected FilesystemAdapter $filesystem;

    public function __construct(
        protected LenderSubmission $submission,
    ) {
        $this->application = $this->submission->application;

        $this->validate();

        $this->encrypter = App::make(Encrypter::class);
        $this->filesystem = Storage::disk();
    }

    public function boot(PendingRequest $request): void
    {
        $localIdentifier = Str::of(static::class)->classBasename()->snake()->toString();
        $request->headers()->add(
            'Nodifi-Request',
            "application:submission:{$localIdentifier}:{$this->submission->external_identifier}"
        );

        if ($this instanceof ShouldTraceRequest) {
            [$payload, $contentType] = match (true) {
                $request->body() instanceof JsonBodyRepository => [(string) $request->createPsrRequest()->getBody(), 'application/json'],
                ! is_null($body = $request->config()->get('body')) => [$body, $request->headers()->get('content-type')],
                ! is_null($json = $request->config()->get('json')) => [json_encode($json), 'application/json'],
                default => [null, null],
            };

            if (is_null($payload)) {
                return;
            }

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

    /**
     * @throws ValidationException
     */
    protected function validate(): void
    {
        if (method_exists($this, 'defaultBody')) {
            Validator::validate($this->defaultBody(), $this->rules());
        }
    }
}
