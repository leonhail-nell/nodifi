<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Models\Application\ReferralHubAgreement as ReferralHubAgreementModel;
use App\Models\Application\ReferralHubAgreementFee;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use App\Nova\Actions\Tenants\GenerateReferralHubAgreementDocument;
use App\Nova\Resource;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Fields\Heading;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Panel;

class ReferralHubAgreement extends Resource
{
    use GeneratesPdfUrl;

    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Application\ReferralHubAgreement>
     */
    public static $model = ReferralHubAgreementModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
    ];

    /**
     * Determine if the user can create new resources.
     */
    public static function authorizedToCreate(Request $request): bool
    {
        return false;
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Boolean::make('Active',
                fn (ReferralHubAgreementModel $agreement) => $agreement->isActive()
            ),

            BelongsTo::make('Group')
                ->readonly()
                ->filterable(),

            BelongsTo::make('Referral Hub')
                ->readonly()
                ->filterable(),

            BelongsTo::make(
                'Referral Hub Agreement Terms',
                'terms',
                ReferralHubAgreementTerms::class
            )
                ->readonly()
                ->filterable(),

            DateTime::make('Executed At')
                ->readonly()
                ->filterable(),

            URL::make('Document', fn (ReferralHubAgreementModel $agreement) => $agreement->document_path ? $this->fileUrl($agreement->document_path) : null)
                ->displayUsing(fn () => '⬇️'),

            DateTime::make('Terminated At')
                ->readonly(),

            Panel::make('Fees', [
                ...$this->createFeeFields(),
            ]),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @return array
     */
    public function cards(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @return array
     */
    public function filters(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @return array
     */
    public function lenses(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @return array
     */
    public function actions(NovaRequest $request)
    {
        return [
            GenerateReferralHubAgreementDocument::make()
                ->confirmText('This will override any previously generated documents, are you sure you want to do this?')
                ->confirmButtonText('Generate'),
        ];
    }

    /**
     * @return array<int, Field>
     */
    protected function createFeeFields(): array
    {
        /** @var ReferralHubAgreementModel $agreement */
        $agreement = $this->resource;

        return $agreement
            ->fees
            // Each agreement has a set of fees per loan type
            ->map(function (ReferralHubAgreementFee $fee) {
                return match ($fee->fee_type) {
                    ReferralHubFeeType::FlatFee => $this->createFlatFeeFields($fee, $fee->fees->items()),
                    ReferralHubFeeType::Percentage => $this->createPercentageFeeFields($fee, $fee->fees->items()),
                };
            })
            ->flatten()
            ->all();
    }

    /**
     * @param  array<int, FlatFeeData>  $fees
     * @return array<int, Field>
     */
    protected function createFlatFeeFields(ReferralHubAgreementFee $fee, array $fees): array
    {
        return [
            Heading::make($fee->loan_type->value)->onlyOnDetail(),

            ...collect($fees)->map(function (FlatFeeData $flatFeeData) {
                $min = $flatFeeData->minimumNaf?->toDollars();
                $max = $flatFeeData->maximumNaf?->toDollars();

                return Text::make("{$min} - {$max}", function () use ($flatFeeData) {
                    return $flatFeeData->feePaid->toDollars();
                })->onlyOnDetail();
            }),
        ];
    }

    /**
     * @param  array<int, PercentageFeeData>  $fees
     * @return array<int, Field>
     */
    protected function createPercentageFeeFields(ReferralHubAgreementFee $fee, array $fees): array
    {
        return [
            Heading::make($fee->loan_type->value)->onlyOnDetail(),

            ...collect($fees)->map(function (PercentageFeeData $percentageFeeData) {
                return Text::make("{$percentageFeeData->amount}%", function () use ($percentageFeeData) {
                    return "up to maximum {$percentageFeeData->maximum?->toDollars()}";
                })->onlyOnDetail();
            }),
        ];
    }
}
