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
                        }
                    },
                ],
            ])->validate();
        } catch (ValidationException $exception) {
            Log::warning("Could not parse Lixi package. {$exception->getMessage()}", [
                'request-id' => $this->requestId(),
                'errors' => $exception->errors(),
            ]);

            throw $exception;
        } finally {
            Storage::put(
                "lixi-request-{$this->requestId()}",
                Crypt::encryptString(json_encode(static::$request->json()))
            );
        }

        return $this;
    }
}
