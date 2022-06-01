<?php

namespace App\Nodifi\Services;

use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Lixi\Enum\SupportedTransactionType;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\TransformLixi;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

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
            Validator::make($this->data(), [
                'lixi' => [
                    'required',
                    'array',
                    function ($attribute, $value, $fail) {
                        try {
                            $this->package = new LixiPackage($value);
                        } catch (Throwable $e) {
                            $fail($e->getMessage());
                        }
                    },
                ],
                'lixi.Package.SchemaVersion.@LIXITransactionType' => [
                    Rule::in(SupportedTransactionType::cases()),
                ],
                'lixi.Package.SchemaVersion.@LIXIVersion' => [
                    function ($attribute, $value, $fail) {
                        if (version_compare($value, '2.6.35', '<')) {
                            $fail('The minimum supported transaction version is 2.6.35');
                        }
                    },
                ],
                'loans.type' => [
                    'nullable',
                    Rule::in(LoanType::toArray()),
                ],
                'loans.product' => [
                    'nullable',
                    Rule::in(LoanProduct::toArray()),
                ],
            ], [
                'lixi.Package.SchemaVersion.@LIXITransactionType.in' => 'Supported LIXI transaction types are: '.implode(', ', SupportedTransactionType::cases()),
                'loans.type.in' => 'Supported loan types are: '.implode(', ', LoanType::toArray()),
                'loans.product.in' => 'Supported loan products are: '.implode(', ', LoanProduct::toArray()),
            ])->validate();
        } catch (ValidationException $e) {
            Log::warning("Invalid Lixi transaction request. {$e->getMessage()}", [
                'request-id' => $this->requestId(),
                'errors' => $e->errors(),
            ]);

            $tenant = tenant('id');

            // Store the *encrypted* package on disk for later review.
            Storage::put(
                "lixi-request-{$tenant}-{$this->requestId()}",
                Crypt::encryptString(static::$request->getContent())
            );

            // Re-throw so this bubbles up to the HTTP kernel for handling
            throw $e;
        }

        return $this;
    }
}
