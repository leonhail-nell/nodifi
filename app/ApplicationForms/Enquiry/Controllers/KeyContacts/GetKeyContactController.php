<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\KeyContacts;

use App\ApplicationForms\Enquiry\Data\Responses\KeyContactData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetKeyContactController extends Controller
{
    #[Operation('Get Key Contact')]
    #[Tag(ApiGroup::Enquiry->value)]
    #[Response(KeyContactData::class)]
    public function __invoke(Application $application, Person $person)
    {
        return KeyContactData::from($person);
    }
}
