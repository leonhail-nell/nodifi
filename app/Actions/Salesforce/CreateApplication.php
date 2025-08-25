<?php

declare(strict_types=1);

namespace App\Actions\Salesforce;

use App\Enums\YesNo;
use App\Http\Requests\Api\CreateSalesforceApplicationRequest;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use RuntimeException;

abstract class CreateApplication
{
    protected Application $application;

    protected array $addresses = [];

    abstract public function __invoke(CreateSalesforceApplicationRequest $request): Application;

    protected function createApplication(
        CreateSalesforceApplicationRequest $request,
        ?Values\ApplicationType $type = null,
    ): Application {
        return $this->application = tap(Application::forceCreate([
            'type' => $type?->value,
            'source_external_reference' => $request->input('opportunityId'),
            'owner_user_id' => $request->input('userId'),
            'group_id' => $request->input('groupId'),
        ]), function (Application $application) use ($request) {
            if ($request->has('status') && $request->has('stage')) {
                $application->update([
                    'status' => ApplicationStatus::from($request->input('status')),
                    'stage' => ApplicationStage::from($request->input('stage')),
                ]);
            }
        });
    }

    protected function createBusiness(?array $data = []): Business
    {
        $data ??= [];

        /** @var \App\Models\Application\Business */
        $business = $this->application->businesses()->create([
            'kind_id' => (Kinds\Business::tryFromNull($data['kind'] ?? null) ?: Kinds\Business::company())->value,
            'business_legal_name' => $data['businessLegalName'] ?? null,
            'registered_business_name' => $data['registeredBusinessName'] ?? null,
            'abn_number' => $data['abnNumber'] ?? null,
            'acn_number' => $data['acnNumber'] ?? null,
            'date_registered_abn' => ($date = $data['dateRegisteredABN'] ?? null) ? Date::parse($date) : null,
            'date_registered_gst' => ($date = $data['dateRegisteredGST'] ?? null) ? Date::parse($date) : null,
            'business_phone_number' => $data['businessPhoneNumber'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        $business->addresses()->attach($this->ensureAddressExists($data['registeredAddress'] ?? []));

        return $business;
    }

    protected function createLoan(
        bool $forBusinessPurposes,
        Kinds\Loan $kind,
        Values\LoanType $type,
    ): Loan {
        /** @var \App\Models\Application\Loan */
        $loan = $this->application->loan()->forceCreate([
            'kind_id' => $kind->value,
            'loan_type' => $type->value,
            'finance_for_business_purposes' => YesNo::fromBooleanValue($forBusinessPurposes),
        ]);

        $this->application->setRelation('loan', $loan);

        return $loan;
    }

    protected function createOccupancy(Person $person, ?array $address): void
    {
        if (is_null($address)) {
            return;
        }

        $address = $this->ensureAddressExists($address);
        $occupancy = $this->application->occupancies()->create([
            'occupancy_situation' => Values\OccupancySituation::current()->value,
        ]);

        $person->occupancies()->save($occupancy);
        $occupancy->address()->associate($address);
        $occupancy->save();
    }

    protected function createPerson(?array $data = []): Person
    {
        $data ??= [];

        $person = $this->application->people()->create([
            'kind_id' => Kinds\Person::individual()->value,
            'first_name' => $data['firstName'] ?? null,
            'middle_name' => $data['middleName'] ?? null,
            'last_name' => $data['lastName'] ?? null,
            'date_of_birth' => $data['dateOfBirth'] ?? null,
            'email' => $data['email'] ?? null,
            'mobile_phone' => $data['mobilePhone'] ?? null,
            'drivers_licence_number' => $data['driversLicenceNumber'] ?? null,
            'drivers_licence_card_number' => $data['driversLicenceCardNumber'] ?? null,
            'drivers_licence_state' => State::tryFrom($data['driversLicenceState'] ?? null),
            'drivers_licence_expiry' => ($date = $data['driversLicenceExpiry'] ?? null) ? Date::parse($date) : null,
        ]);

        $this->createOccupancy($person, $data['residentialAddress'] ?? null);

        return $person;
    }

    protected function ensureAddressExists(array $address): ?Address
    {
        if (empty($address)) {
            return null;
        }

        $fingerprint = $this->fingerprintAddress($address);

        if (isset($this->addresses[$fingerprint])) {
            return $this->addresses[$fingerprint];
        }

        $address = $this->application->addresses()->create([
            'street_number' => $address['streetNumber'] ?? null,
            'street_name' => $address['streetName'] ?? null,
            'street_type' => $address['streetType'] ?? null,
            'suburb' => $address['suburb'] ?? null,
            'state' => $address['state'] ?? null,
            'postcode' => $address['postcode'] ?? null,
            'country' => $address['country'] ?? null,
        ]);

        $this->addresses[$fingerprint] = $address;

        return $address;
    }

    protected function fingerprintAddress(array $address): string
    {
        if (($json = json_encode($address)) === false) {
            throw new RuntimeException('Unable to fingerprint address data.');
        }

        return hash('sha256', $json);
    }

    protected function primaryApplicant(CreateSalesforceApplicationRequest $request): ?array
    {
        return once(function () use ($request) {
            $applicationType = ApplicationType::from($request->input('applicationType'));
            $forBusiness = $request->boolean('financeForBusinessPurposes');
            $isSoleTrader = ApplicationType::commercialSoleTrader()->equals($applicationType);
            $isChattelMortgage = ApplicationType::commercialPAYGChattelMortgage()->equals($applicationType);

            $parties = match (true) {
                $forBusiness && $isSoleTrader,
                $forBusiness && $isChattelMortgage,
                $forBusiness === false => 'people',
                default => 'businesses',
            };

            return $request->collect($parties)->firstWhere(
                fn (array $party) => (bool) $party['isApplicant'] === true
            );
        });
    }
}
