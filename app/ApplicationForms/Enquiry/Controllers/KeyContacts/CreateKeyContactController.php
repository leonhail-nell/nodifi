<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\KeyContacts;

use App\ApplicationForms\Enquiry\Actions\CreateOrUpdateKeyContact;
use App\ApplicationForms\Enquiry\Data\Responses\KeyContactData;
use App\ApplicationForms\Enquiry\Requests\UpdateKeyContactRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\Response as HttpResponse;

class CreateKeyContactController extends Controller
{
    public function __invoke(
        UpdateKeyContactRequest $request,
        Application $application,
        CreateOrUpdateKeyContact $createKeyContact,
    ) {
        return response(
            KeyContactData::from($createKeyContact(
                $request,
                $application,
            )),
            HttpResponse::HTTP_CREATED
        );
    }
}
