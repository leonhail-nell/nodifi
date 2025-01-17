<?php

declare(strict_types=1);

namespace App\Nodifi\Support\RestructureApplication;

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;

final class RestructureToBusinessApplication
{
    private bool $isSecured;

    public function __construct(
        private Application $application,
    ) {
        $this->isSecured = $application->loan?->isSecured() ?: true;
    }

    public static function make(Application $application): self
    {
        return new self(
            application: $application,
        );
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
        if ($this->application->applicant_type?->isPerson()) {
            $this->application->parts()->delete();
        }

        // Update application type.
        $this->application->forceFill([
            'type' => null,
        ])->save();

        // Update loan.
        $this->application->refresh()->loan?->forceFill([
            'kind_id' => Kinds\Loan::company(),
            'loan_type' => $this->isSecured
                ? LoanType::assetFinance()->value
                : LoanType::unsecured()->value,
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])->save();

        return $this->application->refresh();
    }
}
