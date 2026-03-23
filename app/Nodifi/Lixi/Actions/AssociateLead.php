<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Events\Lead\Created;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Lixi\Resources\Contracts\Applicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DetailedComment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Introducer;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use App\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AssociateLead extends LixiAction
{
    private Applicant $applicant;

    private SalesChannel $salesChannel;

    private Introducer $introducer;

    public function execute(): void
    {
        if ($this->isValidLead() === false) {
            return;
        }

        /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant|\App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant|\App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant */
        $this->applicant = $this->getPackage()->applicant();

        if ($this->leadDetailsMissing()) {
            // Given this is a Tick and Flick, if there is no applicant, there is nothing to store.
            $this->traveler->getApplication()->delete();

            $key = sprintf('lixi.Package.Content.Application.%s', class_basename($this->applicant));

            throw ValidationException::withMessages([
                $key => "The {$key} requires a valid name, mobile, and email address.",
            ]);
        }

        $loanType = ReferralHubLoanType::tryFromName($this->request->input('loans.loanType') ?: '');

        tap($this->traveler->getApplication()->leads()->create([
            'application_type' => $this->leadApplicationType(),
            'loan_type' => $this->getLoanType($loanType)->value,
            'source' => $this->getReferralType()->toLeadSource(),
            'form' => (string) $this->getReferralType(),
            'form_version' => 1,
            'expanded' => 1,
            'finance_for_business_purposes' => $this->isFinanceForBusinessPurposes($loanType) ? 'Yes' : 'No',
            'person_1_first_name' => $this->contactFirstName(),
            'person_1_last_name' => $this->contactLastName(),
            'person_1_email' => $this->contactEmail() ?: null,
            'person_1_mobile' => $this->contactMobile() ?: null,
            'person_1_other_phone' => $this->applicant->contactOther() ?: null,
            'person_1_part' => $this->applicant->isBusiness() ? Part::director()->value : Part::applicant()->value,
            'purchase_1_purchase_price' => collect(
                $this->getPackage()->application()->loanDetails
            )->sum('amountRequested') ?: null,
            'notes' => $this->leadNotes() ?: null,
            ...$this->introducerDetails(),
        ]), fn (Lead $lead) => $this->handleLeadCreation($lead));
    }

    protected function leadDetailsMissing(): bool
    {
        return $this->contactDetailsMissing();
    }

    protected function contactFirstName(): string
    {
        if ($this->applicant->hasRelatedPerson()) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson */
            $contact = $this->traveler->getRelatedEntity($this->applicant->relatedPerson());

            return (string) $contact->personName?->firstName;
        }

        return (string) $this->applicant->contactFirstName();
    }

    protected function contactLastName(): string
    {
        if ($this->applicant->hasRelatedPerson()) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson */
            $contact = $this->traveler->getRelatedEntity($this->applicant->relatedPerson());

            return (string) $contact->personName?->surname;
        }

        return (string) $this->applicant->contactLastName();
    }

    protected function contactEmail(): string
    {
        if ($this->applicant->hasRelatedPerson()) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson */
            $contact = $this->traveler->getRelatedEntity($this->applicant->relatedPerson());

            return (string) $contact->contactEmail();
        }

        return (string) $this->applicant->contactEmail();
    }

    protected function contactMobile(): string
    {
        if ($this->applicant->hasRelatedPerson()) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson */
            $contact = $this->traveler->getRelatedEntity($this->applicant->relatedPerson());

            return (string) $contact->contactMobile();
        }

        return (string) $this->applicant->contactMobile();
    }

    protected function contactEmailMissing(): bool
    {
        if ($this->applicant->hasRelatedPerson()) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson */
            $contact = $this->traveler->getRelatedEntity($this->applicant->relatedPerson());

            if (filter_var($contact->contactEmail(), FILTER_VALIDATE_EMAIL) !== false) {
                return false;
            }
        }

        if (is_null($this->applicant->contactEmail())) {
            return true;
        }

        return filter_var($this->applicant->contactEmail(), FILTER_VALIDATE_EMAIL) === false;
    }

    protected function contactMobileMissing(): bool
    {
        if ($this->applicant->hasRelatedPerson()) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson */
            $contact = $this->traveler->getRelatedEntity($this->applicant->relatedPerson());

            if (Str::of((string) $contact->contact?->mobile)->toMobileNumber()->length() === 10) {
                return false;
            }
        }

        if (is_null($this->applicant->contactMobile())) {
            return true;
        }

        return Str::of($this->applicant->contactMobile())->toMobileNumber()->length() !== 10;
    }

    protected function phoneMissing(?string $phone): bool
    {
        if ($this->applicant->hasRelatedPerson()) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson */
            $contact = $this->traveler->getRelatedEntity($this->applicant->relatedPerson());

            if (Str::of((string) $contact->contact?->workPhone)->toAustralianPhoneNumber(disallowMobile: false)->length() === 10) {
                return false;
            }
        }

        if (is_null($phone)) {
            return true;
        }

        return Str::of($phone)->toAustralianPhoneNumber(disallowMobile: false)->length() !== 10;
    }

    protected function contactNameMissing(): bool
    {
        if ($this->applicant->hasRelatedPerson()) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson */
            $contact = $this->traveler->getRelatedEntity($this->applicant->relatedPerson());

            if (filled($contact->personName?->firstName) && filled($contact->personName->surname)) {
                return false;
            }
        }

        if (blank($this->applicant->contactFirstName()) || blank($this->applicant->contactLastName())) {
            return true;
        }

        if ($this->applicantContactNameMissing()) {
            return true;
        }

        return false;
    }

    protected function contactDetailsMissing()
    {
        return match (true) {
            $this->contactNameMissing() => true,
            $this->applicant->isPerson() => $this->individualContactDetailsMissing(),
            $this->applicant->isBusiness() => $this->companyContactDetailsMissing(),
            $this->applicant->isTrust() => $this->trustContactDetailsMissing(),
            default => false
        };
    }

    protected function applicantContactNameMissing(): bool
    {
        return Str::of($this->applicant->contactFirstName() ?: '')->squish()->append(
            Str::of($this->applicant->contactLastName() ?: '')->squish()
        )->length() < 4;
    }

    protected function leadApplicationType(): string
    {
        return (string) match (true) {
            $this->request->filled('loans.application_type') => $this->request->input('loans.application_type'),
            $this->applicant->isBusiness() => ApplicationType::commercialCompany()->value,
            default => ApplicationType::consumerIndividual()->value,
        };
    }

    protected function leadNotes(): string
    {
        return collect($this->traveler->getPackage()->application()->detailedComment)
            ->map(fn (DetailedComment $comment) => $comment->contextDescription
                ? "{$comment->contextDescription}: {$comment->comment}"
                : $comment->comment
            )
            ->when($this->applicant->isBusiness(), fn (Collection $notes) => $notes->push(
                "Business Application: {$this->applicant->businessName}" // @phpstan-ignore-line
            ))
            ->implode("\n");
    }

    protected function getLoanType(?ReferralHubLoanType $loanType): LoanType
    {
        return match (true) {
            ! is_null($loanType) => $loanType->toLoanType(),
            $this->request->filled('loans.type') => LoanType::from($this->request->input('loans.type')),
            default => LoanType::assetFinance(),
        };
    }

    protected function isFinanceForBusinessPurposes(?ReferralHubLoanType $loanType): bool
    {
        if ($this->applicant->isBusiness()) {
            return true;
        }

        return $loanType?->isFinanceForBusiness() ?: false;
    }

    private function individualContactDetailsMissing(): bool
    {
        return $this->contactEmailMissing()
            && $this->contactMobileMissing()
            && $this->phoneMissing($this->applicant->contactHome());
    }

    /**
     * @return array{'introducer_first_name': ?string, 'introducer_last_name': ?string, 'introducer_email': ?string, 'introducer_phone': ?string, 'introducer_business_name': ?string, 'introducer_business_abn': ?string}
     */
    private function introducerDetails(): array
    {
        if (filled($email = $this->introducer->introducerID)) {
            return $this->nodifiIntroducer($email);
        }

        return $this->privateIntroducer();
    }

    private function companyContactDetailsMissing(): bool
    {
        return $this->contactEmailMissing()
            && $this->contactMobileMissing()
            && $this->phoneMissing($this->applicant->contactOffice())
            && $this->phoneMissing($this->applicant->contactOther());
    }

    private function trustContactDetailsMissing(): bool
    {
        return $this->contactEmailMissing()
            && $this->contactMobileMissing()
            && $this->phoneMissing($this->applicant->contactOffice())
            && $this->phoneMissing($this->applicant->contactOther());
    }

    private function handleLeadCreation(Lead $lead): void
    {
        Created::dispatch($lead);

        if (filled($lead->application) && $lead->application->group?->usesNodifiCrm() && in_array($lead->form, [
            Form::myCrmTickFlick(),
            Form::loanOptions(),
        ])) {
            defer(function () use ($lead) {
                $shouldCreateApplication =
                    in_array($this->traveler->getReferralHub()?->id ?: '', config('referral-hubs.hub_ids_direct_opportunity_creation')) ||
                    $lead->form?->isLoanOptions();

                match ($shouldCreateApplication) {
                    true => PushApplicationToNodifiCrm::dispatch($lead->application),
                    default => PushLeadToNodifiCrm::dispatch($lead),
                };
            });
        }
    }

    /**
     * @return array{'introducer_first_name': ?string, 'introducer_last_name': ?string, 'introducer_email': ?string, 'introducer_phone': ?string, 'introducer_business_name': ?string, 'introducer_business_abn': ?string}
     */
    private function nodifiIntroducer(string $identifier): array
    {
        $introducer = User::query()
            ->with('defaultGroup:id,name,abn')
            ->where('email', $identifier)->orWhere('id', $identifier)
            ->select('default_group_id', 'first_name', 'last_name', 'email', 'phone')
            ->firstOrFail();

        return [
            'introducer_first_name' => $introducer->first_name,
            'introducer_last_name' => $introducer->last_name,
            'introducer_email' => $introducer->email,
            'introducer_phone' => $introducer->phone,
            'introducer_business_name' => $introducer->defaultGroup?->name,
            'introducer_business_abn' => $introducer->defaultGroup?->abn,
        ];
    }

    /**
     * @return array{'introducer_first_name': ?string, 'introducer_last_name': ?string, 'introducer_email': ?string, 'introducer_phone': ?string, 'introducer_business_name': ?string, 'introducer_business_abn': ?string}
     */
    private function privateIntroducer(): array
    {
        return [
            'introducer_first_name' => Str::of((string) $this->introducer->contactName)->before(' ')->toString() ?: null,
            'introducer_last_name' => Str::of((string) $this->introducer->contactName)->after(' ')->toString() ?: null,
            'introducer_email' => null,
            'introducer_phone' => null,
            'introducer_business_name' => $this->introducer->companyName,
            'introducer_business_abn' => null,
        ];
    }

    private function isValidLead(): bool
    {
        if ($form = Form::tryFrom($this->traveler->getPackage()->package->publisher?->LIXICode)) {
            $this->traveler->setReferralType($form);

            $this->introducer = $this->traveler->getPackage()->application()->salesChannel?->introducer ?: new Introducer();

            return true;
        }

        $referralHub = $this->traveler->getReferralHub();

        if (is_null($salesChannel = $this->traveler->getPackage()->application()->salesChannel)) {
            return false;
        }

        $this->salesChannel = $salesChannel;

        // As the introducer is currently not coming through correctly we need to
        // check if the referral hub is set to determine if this is a referral.
        if (is_null($introducer = $this->salesChannel->introducer) && is_null($referralHub)) {
            return false;
        }

        $this->introducer = $introducer ?: new Introducer();

        // If the introducerID is missing at this point, this is not a Tick and Flick.
        // No need to proceed with associating a lead as this is a full application.
        if (is_null($referralHub) &&
            is_null($this->introducer->introducerID) &&
            is_null($this->introducer->contactName)
        ) {
            return false;
        }

        return true;
    }
}
