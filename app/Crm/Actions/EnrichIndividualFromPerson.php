<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Jobs\Crm\SyncIndividualWithMyCrmJob;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Values\AustralianPhoneNumber;

final readonly class EnrichIndividualFromPerson
{
    /**
     * Fill blank Individual fields from Person data.
     *
     * Only updates fields that are currently null. Boolean `is_sole_trader` is
     * treated as blank when false (the default) — it can be promoted to true but
     * never demoted. Dispatches `SyncIndividualWithMyCrmJob` if any field changed.
     *
     * @return bool Whether any fields were updated.
     */
    public function __invoke(Individual $individual, Person $person): bool
    {
        $updates = [];

        if (blank($individual->phone) && filled($person->mobile_phone)) {
            $phone = AustralianPhoneNumber::make((string) $person->mobile_phone);

            if ($phone->isValid()) {
                $updates['phone'] = $phone;
            }
        }

        if (blank($individual->email) && filled($person->email)) {
            $updates['email'] = $person->email;
        }

        if (blank($individual->date_of_birth) && filled($person->date_of_birth)) {
            $updates['date_of_birth'] = $person->date_of_birth;
        }

        if (blank($individual->middle_name) && filled($person->middle_name)) {
            $updates['middle_name'] = $person->middle_name;
        }

        // Promote is_sole_trader to true only — never demote from true to false
        if (! $individual->is_sole_trader && $person->is_sole_trader) {
            $updates['is_sole_trader'] = true;
        }

        if (blank($individual->abn) && filled($person->abn)) {
            $updates['abn'] = $person->abn;
        }

        if (blank($individual->abn_registration_date) && filled($person->abn_registration_date)) {
            $updates['abn_registration_date'] = $person->abn_registration_date;
        }

        if (blank($individual->gst_registration_date) && filled($person->gst_registration_date)) {
            $updates['gst_registration_date'] = $person->gst_registration_date;
        }

        if (empty($updates)) {
            return false;
        }

        $individual->update($updates);

        SyncIndividualWithMyCrmJob::dispatch($individual);

        return true;
    }
}
