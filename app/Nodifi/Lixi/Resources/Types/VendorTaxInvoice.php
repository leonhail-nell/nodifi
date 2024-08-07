<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class VendorTaxInvoice extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Types\VendorTaxInvoice\Asset[]|null */
    public ?array $asset;

    public ?string $invoiceNumber;

    public ?CarbonInterface $taxInvoiceDate;

    public ?string $x_DeliverTo;

    public ?string $x_Purchaser;

    public ?string $x_Vendor;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'taxInvoiceDate' => $this->parseDate(data_get($parameters, 'taxInvoiceDate')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_DeliverTo',
            'x_Purchaser',
            'x_Vendor',
        ];
    }
}
