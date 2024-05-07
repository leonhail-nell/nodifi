<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SearchResult extends Data
{
    /** @var \App\Nodifi\Abr\Data\IdentifierSummary[] */
    public DataCollection $ABN;

    /** @var \App\Nodifi\Abr\Data\Simple\IndividualName[] */
    public DataCollection $legalName;

    /** @var \App\Nodifi\Abr\Data\Simple\OrganisationName[] */
    public DataCollection $mainName;

    /** @var \App\Nodifi\Abr\Data\Simple\OrganisationName[] */
    public DataCollection $mainTradingName;

    /** @var \App\Nodifi\Abr\Data\Simple\OrganisationName[] */
    public DataCollection $otherTradingName;

    /** @var \App\Nodifi\Abr\Data\Simple\OrganisationName[] */
    public DataCollection $PBIEName;

    /** @var \App\Nodifi\Abr\Data\Simple\OrganisationName[] */
    public DataCollection $AWEFName;

    /** @var \App\Nodifi\Abr\Data\Simple\OrganisationName[] */
    public DataCollection $businessName;

    /** @var \App\Nodifi\Abr\Data\Simple\OrganisationName[] */
    public DataCollection $dgrFundName;

    /** @var \App\Nodifi\Abr\Data\Simple\Address[] */
    public DataCollection $mainBusinessPhysicalAddress;
}
