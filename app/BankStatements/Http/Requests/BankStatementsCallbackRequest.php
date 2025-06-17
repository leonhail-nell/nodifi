<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

class BankStatementsCallbackRequest extends FormRequest
{
    public const REFERRER_CODE = 'referrerCode';

    public function bankStatementRequestId(): string
    {
        $hash = Str::of($this->input(self::REFERRER_CODE))
            ->explode('-')
            ->skip(1)
            ->first();

        return (string) (Arr::first(Hashids::decode($hash ?? '')) ?? '');
    }

    public function referralCode(): string
    {
        return Str::of($this->input(self::REFERRER_CODE))
            ->explode('-')
            ->first() ?: '';
    }
}
