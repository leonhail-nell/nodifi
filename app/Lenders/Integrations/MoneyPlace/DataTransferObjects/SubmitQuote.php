<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects;

use App\Models\Application\Application;
use Spatie\DataTransferObject\DataTransferObject;

class SubmitQuote extends DataTransferObject
{
    /**
     * Partner Code may be instantiated as `null` and set later using `withPartnerCode`
     */
    public ?string $partnerCode;

    public static function fromApplication(Application $application): self
    {
        return new static([]);
    }

    public function withPartnerCode(string $partnerCode): static
    {
        $this->partnerCode = $partnerCode;

        return $this;
    }
}
