<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class VendorTaxInvoice extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_DeliverTo;

    public ?string $x_Purchaser;

    public ?string $x_Vendor;

    public ?string $invoiceNumber;

    public ?DateTimeImmutable $taxInvoiceDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'taxInvoiceDate' => $this->parseDate(data_get($parameters, 'taxInvoiceDate')),
        ]));
    }
}
