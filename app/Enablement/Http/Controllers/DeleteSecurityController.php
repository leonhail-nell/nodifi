<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

final readonly class DeleteSecurityController
{
    #[Attributes\Operation('Delete Security')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        Application $application,
        Purchase $purchase,
    ) {
        $purchase->delete();

        return response()->noContent();
    }
}
