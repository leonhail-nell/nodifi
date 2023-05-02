<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Models\Application\Loan;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class PaymentDetails extends DataTransferObject
{
    public ?string $accountName;

    public ?string $accountNumber;

    public Stringable $bsb;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'bsb' => strlen($bsb = $parameters['bsb'] ?? '') === 6 ? Str::of($bsb) : new Stringable,
        ]));
    }

    public static function fromModel(Loan $loan): self
    {
        return new self([
            'accountName' => $loan->bank_account_name,
            'bsb' => $loan->bank_bsb_number,
            'accountNumber' => $loan->bank_account_number,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray()), [
            // We store the BSB as ######, but Pepper require it as ###-###
            'bsb' => (string) $this->bsb->whenNotEmpty(function ($bsb) {
                return $bsb->substr(0, 3)->append('-')->append($bsb->substr(3));
            }),
        ]);
    }
}
