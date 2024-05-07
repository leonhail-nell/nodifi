<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use App\Nodifi\Abr\Casts\AbrDateCast;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessEntity extends Data
{
    #[WithCast(AbrDateCast::class)]
    public CarbonInterface $recordLastUpdatedDate;

    /** @var \App\Nodifi\Abr\Data\Identifier[] */
    public DataCollection $ABN;

    /** @var \App\Nodifi\Abr\Data\EntityStatus[] */
    public DataCollection $entityStatus;

    public ?string $ASICNumber;

    public ?EntityType $entityType;

    /** @var \App\Nodifi\Abr\Data\GoodsAndServicesTax[] */
    public DataCollection $goodsAndServicesTax;

    /** @var \App\Nodifi\Abr\Data\IndividualName[] */
    public DataCollection $legalName;

    /** @var \App\Nodifi\Abr\Data\OrganisationName[] */
    public DataCollection $mainName;

    /** @var \App\Nodifi\Abr\Data\OrganisationName[] */
    public DataCollection $mainTradingName;

    /** @var \App\Nodifi\Abr\Data\OrganisationName[] */
    public DataCollection $otherTradingName;

    /** @var \App\Nodifi\Abr\Data\AddressDetails[] */
    public DataCollection $mainBusinessPhysicalAddress;

    public ?AddressFull $mainPostalPhysicalAddress;

    /** @var \App\Nodifi\Abr\Data\OrganisationName[] */
    public DataCollection $businessName;

    /** @var \App\Nodifi\Abr\Data\Registration[] */
    public DataCollection $ACNCRegistration;
}
