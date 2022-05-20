<?php

namespace App\Nodifi\Services;

use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Service;
use Illuminate\Support\Facades\Validator;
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
        Validator::make($this->data(), [
            'lixi' => [
                'required',
                function ($attribute, $value, $fail) {
                    try {
                        new LixiPackage($value);
                    } catch (Throwable $e) {
                        $fail('Could not parse Lixi package. Please check your payload and try again.');
                    }
                },
            ],
        ])->validate();

        return $this;
    }
}
