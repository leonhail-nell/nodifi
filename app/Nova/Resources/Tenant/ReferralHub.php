<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Nova\Resource;
use App\ReferralHubs\Actions\RealignReferralHubFees;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Email;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;
use Outl1ne\MultiselectField\Multiselect;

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
     * Register a callback to be called after the resource is created.
     *
     * @return void
     */
    public static function afterCreate(NovaRequest $request, Model $model)
    {
        /**
         * @var \App\Models\Application\ReferralHub $model
         */
        (new RealignReferralHubFees())->__invoke($model);
    }

    /**
     * Register a callback to be called after the resource is updated.
     *
     * @return void
     */
    public static function afterUpdate(NovaRequest $request, Model $model)
    {
        /**
         * @var \App\Models\Application\ReferralHub $model
         */
        (new RealignReferralHubFees())->__invoke($model, $request->collect('loan_types'));
    }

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
                ->required()
                ->searchable(),

            Text::make('Name')
                ->required(),

            Text::make('Phone')
                ->nullable()
                ->onlyOnForms(),

            Email::make('Email')
                ->nullable()
                ->onlyOnForms(),

            Multiselect::make('Loan Types')
                ->required()
                ->options(array_combine(ReferralHubLoanType::values(), ReferralHubLoanType::values()))
                ->saveAsJSON(),

            Multiselect::make('States')
                ->required()
                ->options(array_flip(AuState::options()))
                ->saveAsJSON(),

            Trix::make('Description')
                ->alwaysShow()
                ->rules('required', 'max:320'),

            Boolean::make('Available')
                ->required(),

            Boolean::make('Open For New Agreements')
                ->default(true)
                ->required(),

            Boolean::make('Supports Co Pilot')
                ->default(false)
                ->required(),

            Boolean::make('Only Enterprise Accessible')
                ->default(false)
                ->required(),

            Boolean::make('Enterprise Receives Notifications')
                ->default(false)
                ->required(),

            Multiselect::make('Enterprise', 'enterprise_ids')
                ->nullable()
                ->options(Group::enterprise()->pluck('name', 'enterprise_id')),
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
