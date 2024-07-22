<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Controllers;

use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class DeleteReferenceController
{
    #[Operation('Delete Reference')]
    #[Tag(ApiGroup::ApplicationFormsReferences->value)]
    #[Response(status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(Application $application, Reference $reference)
    {
        $reference->delete();

        return response()->noContent();
    }
}
