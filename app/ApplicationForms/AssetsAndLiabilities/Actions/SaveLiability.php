<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Actions;

use App\ApplicationForms\AssetsAndLiabilities\Data\Forms\LiabilityFormData;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\FinancialObjects\FinancialObjectMapping;

class SaveLiability
{
    public function __invoke(
        LiabilityFormData $data,
        Application $application,
        ?Liability $liability = null,
    ): Liability {
        $liability ??= Liability::create();

        $liability->update([
            'kind_id' => (string) $data->kind,
            'description_other' => $data->description ?: null,
            'amount_owing' => $data->amountOwing?->toFloat(),
            'amount_financed' => $data->amountFinanced?->toFloat(),
            'credit_limit' => $data->creditLimit?->toFloat(),
            'financial_institution' => $data->financialInstitution?->value,
            'other_institution' => $data->otherInstitution ?: null,
            'to_be_paid_out' => YesNo::fromBooleanValue($data->toBePaidOut)->value,
        ]);

        $expense = $liability->expenses->first() ?: $liability->expenses()->create();

        $expense->update([
            'kind_id' => (string) FinancialObjectMapping::from($liability)
                ->to($expense)
                ->validKinds()
                ->first(),
            'payment_amount' => $data->paymentAmount?->toFloat(),
            'payment_frequency' => $data->paymentFrequency?->value,
        ]);

        FinancialObject::from($liability->refresh())
            ->attachApplication($application)
            ->attachParties(array_map(fn ($id) => Person::find($id), $data->assignedTo));

        return $liability;
    }
}
