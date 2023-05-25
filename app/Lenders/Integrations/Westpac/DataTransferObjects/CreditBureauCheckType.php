<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class CreditBureauCheckType extends DataTransferObject
{
    public string $UniqueID;

    public ?VedaApplicationIDType $vedaApplicationIDs;

    public ?CreditBureauCheckInputType $input;

    public ?string $decisionCode;

    public ?Enum\YesNo $hasError;

    public ?string $errorMessage;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
