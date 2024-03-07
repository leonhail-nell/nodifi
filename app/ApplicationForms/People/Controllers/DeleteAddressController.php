<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class DeleteAddressController extends Controller
{
    #[Operation('Delete Address')]
    #[Tag('Application Forms')]
    #[Response(status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(Application $application, Person $person, Occupancy $occupancy)
    {
        $this->authorize('update', $application);

        $occupancy->delete();

        return response(status: HttpResponse::HTTP_NO_CONTENT);
    }
}
