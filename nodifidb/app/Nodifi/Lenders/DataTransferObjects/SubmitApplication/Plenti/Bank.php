<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Loan;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
use Illuminate\Support\Arr;

class Bank extends PlentiSubmitApplicationRequest
{
    public string $accountNumber;

    /** @var \App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Bsb|string */
    public $bsb;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'bsb' => $this->resolveBsb(Arr::get($parameters, 'bsb')),
        ]));
    }

    public static function fromModel(Loan $loan): self
    {
        return new static([
            'accountNumber' => $loan->bank_account_number,
            'bsb' => $loan->isUnsecured()
                ? ['inputString' => $loan->bank_bsb_number]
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
     * @param  \App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Bsb|string|array  $bsb
     * @return \App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Bsb|string|array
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
