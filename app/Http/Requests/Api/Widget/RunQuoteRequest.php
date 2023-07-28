<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Widget;

use App\Enums\Widget\AssetType;
use App\Http\Requests\Concerns\RunsQuotesFromWidget;
use App\Http\Requests\Contracts\CanRunQuotes;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Widget\Secrets;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class RunQuoteRequest extends FormRequest implements CanRunQuotes
{
    use RunsQuotesFromWidget;

    public function __construct(protected Secrets $secrets)
    {
    }

    public function rules(): array
    {
        return [
            'amount_required' => [
                'required',
                'integer',
                'min:5000',
                'max:10000000',
            ],
            'balloon_requested' => [
                'required',
                'integer',
                'min:0',
                'max:8000',
            ],
            'term_requested' => [
                'required',
                'integer',
                Rule::in([
                    1,
                    2,
                    3,
                    4,
                    5,
                    6,
                    7,
                ]),
            ],
            'asset_type' => [
                'required',
                new Enum(AssetType::class),
            ],
            'asset_condition' => [
                'required',
                new AcceptedEnum(Condition::class),
            ],
            'asset_year' => [
                'required',
                'integer',
                'min:1900',
                'max:'.Date::now()->addYear()->year,
            ],
            'sale_type' => [
                'required',
                new AcceptedEnum(SaleType::class),
            ],
            'residential_status' => [
                'required',
                new AcceptedEnum(ResidentialSituation::class),
            ],
            'residential_move_in_date' => [
                'required',
                'date:Y-m-d',
            ],
            'employment_status' => [
                'required',
                new AcceptedEnum(EmploymentJobStatus::class),
            ],
            'employment_start_date' => [
                'required',
                'date:Y-m-d',
            ],
            'credit_status' => [
                'required',
                new AcceptedEnum(CreditStatus::class),
            ],
            'previously_bankrupt' => [
                'required',
                'boolean',
            ],
            'date_of_birth' => [
                'required',
                'date:Y-m-d',
            ],
        ];
    }

    public function customerDiscountPercentage(): float
    {
        return (float) $this
            ->secrets
            ->group()
            ->settings
            ->widget
            ->customerDiscountRate ?: 0;
    }

    public function requestedBrokerFee(): int
    {
        return $this
            ->secrets
            ->group()
            ->settings
            ->widget
            ->originationFee ?: 0;
    }
}
