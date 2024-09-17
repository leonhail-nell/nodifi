<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Credentials;

use App\Lenders\Credentials\Credentials;
use App\Rules\IntegerType;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $loanWriter
 * @property-read  int  $merchant
 */
class Pepper extends Credentials
{
    protected string $loanWriter;

    protected int $merchant;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'loan-writer' => Arr::get($credentials, 'loan-writer'),
            'merchant' => $this->resolveInteger($credentials, 'merchant'),
        ]);
    }

    public static function attributes(): array
    {
        return [
            'loan-writer' => 'Loan Writer Email',
            'merchant' => 'Merchant ID',
        ];
    }

    public static function default(): self
    {
        return static::make(Arr::only(config('services.pepper'), [
            'loan-writer',
            'merchant',
        ]));
    }

    public static function rules(): array
    {
        return [
            'loan-writer' => ['required', 'email'],
            'merchant' => ['required', 'integer', new IntegerType()],
        ];
    }

    public function makeTester(): CredentialsTester
    {
        return new CredentialsTester($this);
    }

    public function toArray()
    {
        return [
            'loan_writer' => $this->loanWriter,
            'merchant' => $this->merchant,
        ];
    }
}
