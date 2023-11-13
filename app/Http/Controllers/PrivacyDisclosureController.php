<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Http\Requests\ShowPrivacyDisclosureRequest;
use App\Http\Requests\StorePrivacyDisclosureRequest;
use App\Http\Requests\ViewPrivacyDisclosuresRequest;
use App\Http\Resources\PrivacyDisclosureResource;
use App\Models\Application\Application;
use App\Models\Application\Person;

class PrivacyDisclosureController
{
    public function index(
        ViewPrivacyDisclosuresRequest $request,
        Application $application,
        Person $person
    ) {
        return PrivacyDisclosureResource::collection(
            $person->privacyDisclosures()->latest()->get()
        );
    }

    public function show(
        ShowPrivacyDisclosureRequest $request,
        Application $application,
        Person $person
    ) {
        return PrivacyDisclosureResource::make(
            $person->privacyDisclosure
        );
    }

    public function store(
        StorePrivacyDisclosureRequest $request,
        Application $application,
        Person $person
    ) {
        if ($person->privacyDisclosure?->willBeVoid($request->validated())) {
            $person->privacyDisclosure->void();
            $person->load('privacyDisclosure');
        }

        $disclosure = $person->privacyDisclosure ?: $person->privacyDisclosures()->create([
            'application_id' => $application->id,
            ...$request->validated(),
        ]);

        $person->setRelation('privacyDisclosure', $disclosure);

        if ($disclosure->wasRecentlyCreated) {
            CreatePrivacyAndCreditGuide::dispatchSync($person);
        }

        return PrivacyDisclosureResource::make($disclosure);
    }
}
