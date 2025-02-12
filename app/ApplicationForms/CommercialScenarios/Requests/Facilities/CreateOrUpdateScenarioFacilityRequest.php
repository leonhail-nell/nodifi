<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests\Facilities;

use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Models\Application\CommercialScenarioSecurity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateOrUpdateScenarioFacilityRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'type' => [
                'required',
                Rule::enum(FacilityType::class),
            ],
            'useOfFunds' => [
                'present',
                'string',
                'nullable',
                'max:255',
            ],
            'securities' => [
                'array',
            ],
            'securities.*' => [
                'integer',
                Rule::exists(CommercialScenarioSecurity::class, 'id')
                    ->where('commercial_scenario_id', $this->commercialScenario?->id),
            ],
            ...Ruleset::existing($this->enum('type', FacilityType::class)),
            'existing.product' => [
                'required',
                Rule::enum(Product::class),
            ],
            'existing.lender' => [
                'present',
                'string',
                'nullable',
                'max:255',
            ],
            'existing.loanReference' => [
                'present',
                'string',
                'nullable',
                'max:255',
            ],
            'existing.hasManualRepaymentsCalculation' => [
                'required',
                'boolean',
            ],
            'existing.manualMonthlyRepayment' => [
                'required_if:existing.hasManualRepaymentsCalculation,true',
                'exclude_unless:existing.hasManualRepaymentsCalculation,true',
                'required',
                'numeric',
                'min:0',
            ],
            'existing.manualAnnualRepayment' => [
                'required_if:existing.hasManualRepaymentsCalculation,true',
                'exclude_unless:existing.hasManualRepaymentsCalculation,true',
                'required',
                'numeric',
                'min:0',
            ],
            'existing.manualBufferedMonthlyRepayment' => [
                'required_if:existing.hasManualRepaymentsCalculation,true',
                'exclude_unless:existing.hasManualRepaymentsCalculation,true',
                'required',
                'numeric',
                'min:0',
            ],
            'existing.manualBufferedAnnualRepayment' => [
                'required_if:existing.hasManualRepaymentsCalculation,true',
                'exclude_unless:existing.hasManualRepaymentsCalculation,true',
                'required',
                'numeric',
                'min:0',
            ],
            ...Ruleset::proposed($this->enum('type', FacilityType::class)),
            'proposed.product' => [
                'required',
                Rule::enum(Product::class),
            ],
            'proposed.lender' => [
                'present',
                'string',
                'nullable',
                'max:255',
            ],
            'proposed.hasManualRepaymentsCalculation' => [
                'required',
                'boolean',
            ],
            'proposed.manualMonthlyRepayment' => [
                'required_if:proposed.hasManualRepaymentsCalculation,true',
                'exclude_unless:proposed.hasManualRepaymentsCalculation,true',
                'numeric',
                'min:0',
            ],
            'proposed.manualAnnualRepayment' => [
                'required_if:proposed.hasManualRepaymentsCalculation,true',
                'exclude_unless:proposed.hasManualRepaymentsCalculation,true',
                'numeric',
                'min:0',
            ],
            'proposed.manualBufferedMonthlyRepayment' => [
                'required_if:proposed.hasManualRepaymentsCalculation,true',
                'exclude_unless:proposed.hasManualRepaymentsCalculation,true',
                'numeric',
                'min:0',
            ],
            'proposed.manualBufferedAnnualRepayment' => [
                'required_if:proposed.hasManualRepaymentsCalculation,true',
                'exclude_unless:proposed.hasManualRepaymentsCalculation,true',
                'numeric',
                'min:0',
            ],
        ];
    }
}
