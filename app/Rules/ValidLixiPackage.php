<?php

namespace App\Rules;

use App\Nodifi\Lixi\LixiDataTransferObjectError;
use App\Nodifi\Lixi\LixiPackage;
use Illuminate\Contracts\Validation\Rule;

class ValidLixiPackage implements Rule
{
    protected ?string $message;

    public function passes($attribute, $value)
    {
        try {
            LixiPackage::make($value);

            return true;
        } catch (LixiDataTransferObjectError $e) {
            $this->message = $e->getMessage();
        }

        return false;
    }

    public function message()
    {
        return $this->message;
    }
}
