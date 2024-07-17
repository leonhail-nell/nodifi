<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Nova\Resource;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\MultiSelect;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Http\Requests\NovaRequest;

class ReferralHub extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Application\ReferralHub>
     */
    public static string $model = \App\Models\Application\ReferralHub::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',
    ];

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()
                ->sortable()
                ->readonly(),

            BelongsTo::make('Group')
                ->required(),

            Text::make('Name')
                ->required(),

            URL::make('Logo Path')
                ->nullable()
                ->displayUsing(fn () => $this->resource->logo_path),

            Text::make('Loan Types')
                ->readonly()
                ->filterable(fn ($request, $query, $value, $attribute) => $query->where($attribute, 'LIKE', "%{$value}%"))
                ->showOnIndex()
                ->showOnDetail()
                ->hideWhenUpdating()
                ->hideWhenCreating(),

            MultiSelect::make('Loan Types')
                ->required()
                ->onlyOnForms()
                ->options(array_flip(ReferralHubLoanType::options()))
                ->displayUsingLabels(),

            Text::make('States')
                ->readonly()
                ->filterable(fn ($request, $query, $value, $attribute) => $query->where($attribute, 'LIKE', "%{$value}%"))
                ->showOnIndex()
                ->showOnDetail()
                ->hideWhenUpdating()
                ->hideWhenCreating(),

            MultiSelect::make('States')
                ->required()
                ->onlyOnForms()
                ->options(array_flip(AuState::options()))
                ->displayUsingLabels(),

            Trix::make('Description')
                ->required(),

            Boolean::make('Available')
                ->required(),

            Boolean::make('Supports Co Pilot')
                ->default(false)
                ->required(),

            Boolean::make('Trigger Assister Submission')
                ->default(false)
                ->required(),
        ];
    }

    /**
     * Get the cards available for the request.
     */
    public function cards(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     */
    public function filters(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     */
    public function lenses(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     */
    public function actions(NovaRequest $request): array
    {
        return [];
    }
}
