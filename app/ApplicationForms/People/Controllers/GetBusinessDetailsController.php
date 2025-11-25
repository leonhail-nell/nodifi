<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\BusinessDetailsData;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Validation\ValidationException;

final readonly class GetBusinessDetailsController
{
    public function __invoke(Application $application, Person $person)
    {
        throw_unless(
            $person->is_sole_trader,
             ValidationException::withMessages([
                'person' => 'Person must be a sole trader to retrieve business details.',
            ])
        );

        return BusinessDetailsData::fromPerson(
            $person
        );
    }
}
