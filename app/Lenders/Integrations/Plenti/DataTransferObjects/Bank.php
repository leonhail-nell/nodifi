<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Loan;
use Illuminate\Support\Arr;

class Bank extends PlentiSubmitApplicationRequest
{
    public string $accountNumber;

    /** @var \App\Lenders\Integrations\Plenti\DataTransferObjects\Bsb|string */
    public $bsb;

    public function __construct(array $parameters = [])
    {
        if ($parameters['bsb'] == '000000') {
            $parameters['bsb'] = '';
        }

        parent::__construct(array_merge($parameters, [
            'bsb' => $this->resolveBsb(Arr::get($parameters, 'bsb', '')),
        ]));
    }

    public static function fromModel(Loan $loan): self
    {
        return new static([
            'accountNumber' => $loan->bank_bsb_number ? $loan->bank_account_number : '',
            'bsb' => $loan->isUnsecured()
                ? ['inputString' => $loan->bank_bsb_number ?? '']
                : (string) $loan->bank_bsb_number,
        ]);
    }

    protected static function rules(): array
    {
        return [
            'accountNumber' => [
                'max:11',
            ],
        ];
    }

    /**
     * @param  \App\Lenders\Integrations\Plenti\DataTransferObjects\Bsb|string|array  $bsb
     * @return \App\Lenders\Integrations\Plenti\DataTransferObjects\Bsb|string|array
     */
    private function resolveBsb($bsb)
    {
        if ($bsb instanceof Bsb) {
            return $bsb;
        }

        if (is_array($bsb)) {
            return $bsb;
        }

        return (string) $bsb;
    }
}
