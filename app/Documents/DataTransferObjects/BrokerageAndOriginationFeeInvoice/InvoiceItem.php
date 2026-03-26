<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\BrokerageAndOriginationFeeInvoice;

use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Nodifi\Money\Money;

final readonly class InvoiceItem
{
    public function __construct(
        public BrokerageAndOriginationInvoiceType $type,
        public string $description,
        public Money $priceIncGst,
    ) {}
}
