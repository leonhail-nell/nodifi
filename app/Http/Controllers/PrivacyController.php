<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Application\Person;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redirect;
use Vinkla\Hashids\Facades\Hashids;

class PrivacyController
{
    public function __invoke(string $personHashId)
    {
        $person = Person::with('privacyDisclosure:person_id,url')
            ->where('id', Hashids::decode($personHashId))
            ->firstOrFail();

        abort_unless(
            $person->privacyDisclosure,
            Response::HTTP_BAD_REQUEST,
            'Applicant does not have a current privacy disclosure record.'
        );

        return Redirect::away($person->privacyDisclosure->url);
    }
}
