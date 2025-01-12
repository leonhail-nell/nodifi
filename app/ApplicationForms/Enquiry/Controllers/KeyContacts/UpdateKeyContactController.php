<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\KeyContacts;

use App\ApplicationForms\Enquiry\Actions\CreateOrUpdateKeyContact;
use App\ApplicationForms\Enquiry\Data\Responses\KeyContactData;
use App\ApplicationForms\Enquiry\Requests\UpdateKeyContactRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;

class UpdateKeyContactController extends Controller
{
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
