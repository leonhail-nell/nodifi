<?php

namespace App\Nodifi\Lixi\Concerns;

use App\Nodifi\Lixi\LixiDataTransferObjectError;

trait ValidatesLixiPackage
{
    private bool $valid = true;

    private ?string $validationMessage;

    public static function validate(array $payload)
    {
        try {
            $package = static::make($payload);
        } catch (LixiDataTransferObjectError $e) {
            return new class($e->getMessage()) {
                use ValidatesLixiPackage;

                public function __construct($message)
                {
                    $this->valid = false;
                    $this->validationMessage = $message;
                }
            };
        }

        return $package;
    }

    public function isValid(): bool
    {
        return $this->valid;
    }

    public function isInvalid(): bool
    {
        return ! $this->isValid();
    }

    public function validationMessage(): ?string
    {
        return $this->validationMessage;
    }
}
