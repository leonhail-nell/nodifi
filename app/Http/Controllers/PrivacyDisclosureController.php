<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Documents\Jobs\SendPrivacyAndCreditGuideNotification;
use App\Http\Requests\ShowPrivacyDisclosureRequest;
use App\Http\Requests\StorePrivacyDisclosureRequest;
use App\Http\Requests\ViewPrivacyDisclosuresRequest;
use App\Http\Resources\PrivacyDisclosureResource;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Exception;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class PrivacyDisclosureController
{
    public function index(
        ViewPrivacyDisclosuresRequest $request,
        Application $application,
        Person $person,
    ) {
        return PrivacyDisclosureResource::collection(
            $person->privacyDisclosures()->latest()->get()
        );
    }

    public function show(
        ShowPrivacyDisclosureRequest $request,
        Application $application,
        Person $person,
    ) {
        return PrivacyDisclosureResource::make(
            $person->privacyDisclosure
        );
    }

    public function store(
        StorePrivacyDisclosureRequest $request,
        Application $application,
        Person $person,
    ) {
        if ($person->privacyDisclosure?->willBeVoid([
            'loan_writer_id' => $application->loan_writer->id,
            ...$request->validated(),
        ])) {
            $person->privacyDisclosure->void();
            $person->load('privacyDisclosure');
        }

        $disclosure = $person->privacyDisclosure ?: $person->privacyDisclosures()->create([
            'application_id' => $application->id,
            'loan_writer_id' => $application->loan_writer->id,
            ...$request->validated(),
        ]);

        $person->setRelation('privacyDisclosure', $disclosure);

        if ($disclosure->wasRecentlyCreated) {
            try {
                CreatePrivacyAndCreditGuide::dispatchSync($person);
                SendPrivacyAndCreditGuideNotification::dispatchSync($disclosure);
            } catch (Exception $e) {
                $disclosure->delete();

                Log::error('Unable to generate Privacy '.$e->getMessage());

                return response()->json(['message' => 'Unable to generate Privacy, please contact your account manager'], Response::HTTP_BAD_REQUEST);
            }
        } else {
            SendPrivacyAndCreditGuideNotification::dispatchSync($disclosure);
        }

        return PrivacyDisclosureResource::make($disclosure);
    }
}
