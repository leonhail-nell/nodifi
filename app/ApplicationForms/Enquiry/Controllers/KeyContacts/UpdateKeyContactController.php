<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\KeyContacts;

use App\ApplicationForms\Enquiry\Actions\CreateOrUpdateKeyContact;
use App\ApplicationForms\Enquiry\Data\Responses\KeyContactData;
use App\ApplicationForms\Enquiry\Requests\UpdateKeyContactRequest;
use App\ApplicationForms\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class UpdateKeyContactController extends Controller
{
    #[Operation('Update Key Contact')]
    #[Tag(ApiGroup::Enquiry->value)]
    #[Request(UpdateKeyContactRequest::class)]
    #[Response(KeyContactData::class)]
    public function __invoke(
        UpdateKeyContactRequest $request,
        Application $application,
        Person $person,
        CreateOrUpdateKeyContact $updateKeyContact,
    ) {
        return KeyContactData::from($updateKeyContact(
            $request,
            $application,
            $person,
            $person->current_occupancy
        ));
    }
}
