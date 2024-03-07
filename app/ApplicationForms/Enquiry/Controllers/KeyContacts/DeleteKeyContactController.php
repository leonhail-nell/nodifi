<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\KeyContacts;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class DeleteKeyContactController extends Controller
{
    #[Operation('Delete Key Contact')]
    #[Tag('Application Steps')]
    #[Response(status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(Application $application, Person $person)
    {
        $this->authorize('delete', $person);

        $person->parentParts()->where('kind_id', PartKind::keyContact())->delete();

        return response()->noContent();
    }
}
