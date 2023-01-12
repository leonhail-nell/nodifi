<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Credentials\Pepper;

use App\Nodifi\Lenders\Credentials\Credentials;
use App\Rules\IntegerType;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $clientId
 * @property-read  string  $clientSecret
 * @property-read  string  $loanWriter
 * @property-read  int  $merchant
 */
abstract class Pepper extends Credentials
{
    protected string $clientId;

    protected string $clientSecret;

    protected string $loanWriter;

    protected int $merchant;

    public static function default(): self
    {
        $credentials = config('services.pepper');

        return static::make([
            'client-id' => Arr::get($credentials, 'client-id'),
            'client-secret' => Arr::get($credentials, 'client-secret'),
            'loan-writer' => Arr::get($credentials, 'loan-writer'),
            'merchant' => (int) Arr::get($credentials, 'merchant'),
        ]);
    }

    public static function rules(): array
    {
        return [
            'client-id' => ['required'],
            'client-secret' => ['required'],
            'loan-writer' => ['required', 'email'],
            'merchant' => ['required', 'integer', new IntegerType],
        ];
    }

    public function toArray()
    {
        return [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'loan_writer' => $this->loanWriter,
            'merchant' => $this->merchant,
        ];
    }
}
