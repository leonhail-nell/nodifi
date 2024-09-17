<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\SecurityFormData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\OpenApi\Attributes;

final readonly class GetSecurityController
{
    #[Attributes\Operation('Get Security')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(SecurityFormData::class)]
    public function __invoke(
        Application $application,
        Purchase $purchase,
    ) {
        return SecurityFormData::fromPurchase($purchase);
    }
}
