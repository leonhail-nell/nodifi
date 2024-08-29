<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\SecurityIndexData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;

final readonly class GetSecuritiesController
{
    #[Attributes\Operation('Get Securities')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(SecurityIndexData::class, isCollection: true)]
    public function __invoke(
        Application $application,
    ) {
        return $application
            ->purchases
            ->map(SecurityIndexData::fromPurchase(...));
    }
}
