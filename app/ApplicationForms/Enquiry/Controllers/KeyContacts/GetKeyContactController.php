<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\KeyContacts;

use App\ApplicationForms\Enquiry\Data\Responses\KeyContactData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetKeyContactController extends Controller
{
    public function __invoke(Application $application, Person $person)
    {
        return KeyContactData::from($person);
    }
}
