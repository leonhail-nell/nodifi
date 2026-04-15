<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use App\Nodifi\Abr\Data\Simple\Address;
use App\Nodifi\Abr\Data\Simple\IndividualName;
use App\Nodifi\Abr\Data\Simple\OrganisationName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SearchResult extends Data
{
    /** @var IdentifierSummary[] */
    public DataCollection $ABN;

    /** @var IndividualName[] */
    public DataCollection $legalName;

    /** @var OrganisationName[] */
    public DataCollection $mainName;

    /** @var OrganisationName[] */
    public DataCollection $mainTradingName;

    /** @var OrganisationName[] */
    public DataCollection $otherTradingName;

    /** @var OrganisationName[] */
    public DataCollection $PBIEName;

    /** @var OrganisationName[] */
    public DataCollection $AWEFName;

    /** @var OrganisationName[] */
    public DataCollection $businessName;

    /** @var OrganisationName[] */
    public DataCollection $dgrFundName;

    /** @var Address[] */
    public DataCollection $mainBusinessPhysicalAddress;
}
