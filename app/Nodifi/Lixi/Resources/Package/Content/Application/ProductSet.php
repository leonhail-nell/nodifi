<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet\Contact;

class ProductSet extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?Contact $contact;

    public ?string $lodgementReferenceNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet\Product[]|null */
    public ?array $product;

    public ?string $x_PrimaryApplicant;

    public function references(): array
    {
        return [
            'x_PrimaryApplicant',
        ];
    }
}
