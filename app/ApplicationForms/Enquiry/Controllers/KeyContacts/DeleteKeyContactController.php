<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\KeyContacts;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part as PartKind;

class DeleteKeyContactController extends Controller
{
    public function __invoke(Application $application, Person $person)
    {
        $person->parentParts()->where('kind_id', PartKind::keyContact())->delete();

        return response()->noContent();
    }
}
