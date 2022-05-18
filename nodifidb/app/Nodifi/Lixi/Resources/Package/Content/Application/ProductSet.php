<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProductSet extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?Contact $contact;

    public ?string $lodgementReferenceNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet\Product[]|null */
    public ?array $product;

    public ?string $x_PrimaryApplicant;
}
