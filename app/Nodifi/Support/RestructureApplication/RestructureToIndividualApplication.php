<?php

declare(strict_types=1);

namespace App\Nodifi\Support\RestructureApplication;

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

final class RestructureToIndividualApplication
{
    private bool $isSecured;

    private bool $isCommercial;

    private ?Person $primaryApplicant;

    private ?Person $secondPerson;

    private ?Kinds\Part $secondPersonRole;

    public function __construct(
        private Application $application,
    ) {
        $this->isSecured = $application->loan?->isSecured() ?: true;
        $this->isCommercial = $application->isCommercial();
        $this->primaryApplicant = $application->primaryApplicant();
        $this->secondPerson = $application->secondaryPerson();
        $this->secondPersonRole = $this->secondPerson?->isNonBorrower()
            ? Kinds\Part::nonBorrowingSpouse()
            : Kinds\Part::applicant();
    }

    public static function make(Application $application): self
    {
        return new self(
            application: $application,
        );
    }

    public function commercial(bool $isCommercial = true): self
    {
        $this->isCommercial = $isCommercial;

        return $this;
    }

    public function consumer(bool $isConsumer = true): self
    {
        $this->isCommercial = ! $isConsumer;

        return $this;
    }

    public function secured(bool $isSecured = true): self
    {
        $this->isSecured = $isSecured;

        return $this;
    }

    public function unsecured(bool $isUnsecured = true): self
    {
        $this->isSecured = ! $isUnsecured;

        return $this;
    }

    public function withPrimaryApplicant(Person $person): self
    {
        $this->primaryApplicant = $person;

        return $this;
    }

    public function withNonBorrowingSpouse(Person $person): self
    {
        $this->secondPerson = $person;

        $this->secondPersonRole = Kinds\Part::nonBorrowingSpouse();

        return $this;
    }

    public function withSecondApplicant(Person $person): self
    {
        $this->secondPerson = $person;

        $this->secondPersonRole = Kinds\Part::applicant();

        return $this;
    }

    public function save(): Application
    {
        // Ensure application exists.
        if (blank($this->application->id)) {
            $this->application->save();
        }

        // Ensure loan exists.
        if ($this->application->loan()->doesntExist()) {
            $this->application->loan()->create();
        }

        // Tear down application structure.
        $this->application->parts()->delete();

        // Update application type.
        $this->application->forceFill([
            'type' => null,
        ])->save();

        // Update loan.
        $this->application->refresh()->loan?->forceFill([
            'kind_id' => $this->isCommercial
                ? (string) Kinds\Loan::soleTrader()
                : (string) Kinds\Loan::individual(),
            'loan_type' => $this->isSecured
                ? LoanType::assetFinance()->value
                : LoanType::unsecured()->value,
            'finance_for_business_purposes' => YesNo::fromBooleanValue($this->isCommercial)?->value,
        ])->save();

        $this->application->refresh();

        // Add primary borrower.
        $primary = $this->primaryApplicant ?: Person::create();
        $primary->update([
            'kind_id' => Kinds\Person::individual(),
        ]);
        $primary->application()
            ->associate($this->application)
            ->save();
        AddApplicationPart::make($this->application)
            ->add($primary)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        // Add second person.
        if (filled($this->secondPerson) && ! $this->isCommercial) {
            $this->secondPerson->update([
                'kind_id' => Kinds\Person::individual(),
            ]);
            $this->secondPerson
                ->application()
                ->associate($this->application)
                ->save();
            AddApplicationPart::make($this->application)
                ->add($this->secondPerson)
                ->toLoan()
                ->as($this->secondPersonRole ?: Kinds\Part::applicant())
                ->save();
        }

        return $this->application->refresh();
    }
}
