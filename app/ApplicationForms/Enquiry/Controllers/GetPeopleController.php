<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetPeopleController
{
    #[Operation('Get Attachable People for Key Contacts')]
    #[Tag(ApiGroup::Enquiry->value)]
    #[Response(PersonData::class, isCollection: true)]
    public function __invoke(
        Application $application,
    ) {
        return PersonData::collection(
            $application
                ->people
                ->reject->isKeyContact()
                ->values()
        );
    }
}
