<?php

namespace App\Nodifi\Services;

use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Service;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;

class LixiTransactionService extends Service
{
    protected $name = 'lixi-transaction';

    protected $dispatchEvent = true;

    protected function runService(): void
    {
        $this
            ->ensureValidPayload();
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureValidPayload(): self
    {
        try {
            Validator::make($this->data(), [
                'lixi' => [
                    'required',
                    function ($attribute, $value, $fail) {
                        try {
                            new LixiPackage($value);
                        } catch (Throwable $e) {
                            $fail('Please check your payload and try again.');

                            Log::warning("Could not parse Lixi package. {$e->getMessage()}", [
                                'request-id' => $this->requestId(),
                            ]);
                        }
                    },
                ],
            ])->validate();
        } catch (ValidationException $e) {
            Log::warning("Invalid Lixi transaction request. {$e->getMessage()}", [
                'request-id' => $this->requestId(),
                'errors' => $e->errors(),
            ]);

            // Re-throw so this bubbles up to the HTTP kernel for handling
            throw $e;
        } finally {
            // Store the *encrypted* package on disk for later review.
            Storage::put(
                "lixi-request-{$this->requestId()}",
                Crypt::encryptString(static::$request->getContent())
            );
        }

        return $this;
    }
}
