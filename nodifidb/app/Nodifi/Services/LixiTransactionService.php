<?php

namespace App\Nodifi\Services;

use App\Http\Requests\LixiTransactionRequest;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\TransformLixi;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LixiTransactionService extends Service
{
    protected $name = 'lixi-transaction';

    protected $dispatchEvent = true;

    protected LixiPackage $package;

    protected function runService(): void
    {
        $this->ensureValidPayload();

        $application = TransformLixi::make($this->package, static::$request->user())->toNodifi();

        $this->responseStatus = Response::HTTP_CREATED;
        $this->responseData = [
            'message' => 'Application successfully created',
            'application' => [
                'guid' => $application->guid,
            ],
        ];
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureValidPayload(): self
    {
        try {
            App::make(LixiTransactionRequest::class);

            $this->package = new LixiPackage(static::$request->json('lixi'));
        } catch (ValidationException $e) {
            Log::warning("Invalid Lixi transaction request. {$e->getMessage()}", [
                'request-id' => $this->requestId(),
                'errors' => $e->errors(),
            ]);

            // Store the *encrypted* package on disk for later review.
            Storage::put(
                "lixi-request-{$this->requestId()}",
                Crypt::encryptString(static::$request->getContent())
            );

            // Re-throw so this bubbles up to the HTTP kernel for handling
            throw $e;
        }

        return $this;
    }
}
