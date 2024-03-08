<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\KeyContacts;

use App\ApplicationForms\Enquiry\Actions\CreateOrUpdateKeyContact;
use App\ApplicationForms\Enquiry\Data\Requests\UpdateKeyContactRequest;
use App\ApplicationForms\Enquiry\Data\Responses\KeyContactData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class CreateKeyContactController extends Controller
{
    #[Operation('Update Key Contact')]
    #[Tag('Application Steps')]
    #[Request(UpdateKeyContactRequest::class)]
    #[Response(KeyContactData::class, status: HttpResponse::HTTP_CREATED)]
    public function __invoke(
        UpdateKeyContactRequest $request,
        Application $application,
        CreateOrUpdateKeyContact $createKeyContact,
    ) {
        $this->authorize('update', $application);

        return response(
            KeyContactData::from($createKeyContact(
                $request,
                $application,
            )),
            HttpResponse::HTTP_CREATED
        );
    }
}
