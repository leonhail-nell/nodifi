<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Trust extends FlexibleDataTransferObject
{
    public DistributionStructure $distributionStructure;

    /** @var null|\App\Nodifi\SimpleKyc\Verify\Resources\Beneficiary[] */
    public array $beneficiaries;

    /** @var null|\App\Nodifi\SimpleKyc\Verify\Resources\TrusteeRole[] */
    public array $trusteesAndOtherRoles;
}
