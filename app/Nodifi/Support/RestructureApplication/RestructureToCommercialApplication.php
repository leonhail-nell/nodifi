<?php

declare(strict_types=1);

namespace App\Nodifi\Support\RestructureApplication;

use App\Enablement\Actions\SaveDefaultProductType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\RestructureApplication\Concerns\VoidCurrentPrivacy;

final class RestructureToCommercialApplication
{
    use VoidCurrentPrivacy;

    public function __construct(
        private Application $application,
    ) {}

    public static function make(Application $application): self
    {
        return new self(
            application: $application,
        );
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
            'type' => ApplicationType::commercialLending()->value,
        ])->save();

        // Update loan.
        $this->application->refresh()->loan?->forceFill([
            'kind_id' => Kinds\Loan::company(),
            'product_type' => null,
            'loan_type' => LoanType::unknown()->value,
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])->save();

        // Update product type.
        (new SaveDefaultProductType())->__invoke($this->application);

        // Void Privacies
        $this->voidCurrentPrivacyForPeople();

        return $this->application->refresh();
    }
}
