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

    /** @var Identifier[] */
    public DataCollection $ABN;

    /** @var EntityStatus[] */
    public DataCollection $entityStatus;

    public ?string $ASICNumber;

    public ?EntityType $entityType;

    /** @var GoodsAndServicesTax[] */
    public DataCollection $goodsAndServicesTax;

    /** @var IndividualName[] */
    public DataCollection $legalName;

    /** @var OrganisationName[] */
    public DataCollection $mainName;

    /** @var OrganisationName[] */
    public DataCollection $mainTradingName;

    /** @var OrganisationName[] */
    public DataCollection $otherTradingName;

    /** @var AddressDetails[] */
    public DataCollection $mainBusinessPhysicalAddress;

    public ?AddressFull $mainPostalPhysicalAddress;

    /** @var OrganisationName[] */
    public DataCollection $businessName;

    /** @var Registration[] */
    public DataCollection $ACNCRegistration;
}
