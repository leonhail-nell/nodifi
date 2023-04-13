<?php

namespace App\Nodifi\Lixi\Actions;

use App\Events\Lead\Created;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AssociateLead extends LixiAction
{
    public function execute(): void
    {
        if (is_null(($application = $this->traveler->getPackage()->application())->salesChannel?->introducer)) {
            return;
        }

        // If the introducerID is missing at this point, this is not a Tick and Flick.
        // No need to proceed with associating a lead as this is a full application.
        if (is_null($application->salesChannel->introducer->introducerID)) {
            return;
        }

        /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant|null */
        $applicant = collect($application->personApplicant ?: [])->first();

        if ($this->leadDetailsMissing($applicant)) {
            // Given this is a Tick and Flick, if there is no applicant, there is nothing to store.
            $this->traveler->getApplication()->delete();

            throw ValidationException::withMessages([
                'lixi.Package.Content.Application.PersonApplicant' => 'The lixi.Package.Content.Application.PersonApplicant is required.',
            ]);
        }

        tap($this->traveler->getApplication()->leads()->create([
            'application_type' => $this->request->input('loans.application_type') ?: ApplicationType::consumerIndividual()->value,
            'loan_type' => $this->request->input('loans.type') ?: LoanType::assetFinance()->value,
            'form' => (string) Form::tickNFlick(),
            'form_version' => 1,
            'finance_for_business_purposes' => 'No',
            'person_1_first_name' => $applicant->personName->firstName,
            'person_1_middle_name' => $applicant->personName->middleNames,
            'person_1_last_name' => $applicant->personName->surname,
            'person_1_email' => collect($applicant?->contact?->emailAddress)->first()?->email,
            'person_1_mobile' => $applicant?->contact?->mobile?->number,
            'person_1_other_phone' => $applicant?->contact?->homePhone?->number,
        ]), fn (Lead $lead) => Created::dispatch($lead));
    }

    protected function leadDetailsMissing(?PersonApplicant $applicant): bool
    {
        if (is_null($applicant)) {
            return true;
        }

        if ($this->isApplicantNameMissing($applicant)) {
            return true;
        }

        if (is_null($applicant->contact)) {
            return true;
        }

        if ($this->isEmailMissing($applicant)
            && $this->isMobileMissing($applicant)
            && $this->isHomePhoneMissing($applicant)
        ) {
            return true;
        }

        return false;
    }

    protected function isEmailMissing(PersonApplicant $applicant): bool
    {
        if (is_null($applicant->contact->emailAddress)) {
            return true;
        }

        return filter_var($applicant->contact->emailAddress[0]->email ?? null, FILTER_VALIDATE_EMAIL) === false;
    }

    protected function isMobileMissing(PersonApplicant $applicant): bool
    {
        if (is_null($applicant->contact->mobile)) {
            return true;
        }

        return Str::of($applicant->contact->mobile->number)->toMobileNumber()->length() !== 10;
    }

    protected function isHomePhoneMissing(PersonApplicant $applicant): bool
    {
        if (is_null($applicant->contact->homePhone)) {
            return true;
        }

        return Str::of($applicant->contact->homePhone->number)->toAustralianPhoneNumber()->length() !== 10;
    }

    protected function isApplicantNameMissing(PersonApplicant $applicant): bool
    {
        if (is_null($applicant->personName)) {
            return true;
        }

        if (Str::of($applicant->personName->firstName)->squish()->append(Str::of($applicant->personName->surname)->squish())->length() < 4) {
            return true;
        }

        return false;
    }
}
