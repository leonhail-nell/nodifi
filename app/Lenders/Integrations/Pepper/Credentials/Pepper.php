<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Credentials;

use App\Lenders\Credentials\Credentials;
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
    protected string $loanWriter;

    protected int $merchant;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'loan-writer' => Arr::get($credentials, 'loan-writer'),
            'merchant' => (int) Arr::get($credentials, 'merchant'),
        ]);
    }

    public function makeTester(): CredentialsTester
    {
        return new CredentialsTester($this);
    }

    public static function default(): self
    {
        return static::make(Arr::only(config('services.pepper.consumer'), [
            'loan-writer',
            'merchant',
        ]));
    }

    public static function rules(): array
    {
        return [
            'loan-writer' => ['required', 'email'],
            'merchant' => ['required', 'integer', new IntegerType],
        ];
    }

    public function toArray()
    {
        return [
            'loan_writer' => $this->loanWriter,
            'merchant' => $this->merchant,
        ];
    }
}
