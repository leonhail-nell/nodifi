<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Nova\Resource;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;

class ReferralHubAgreementTerms extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Application\ReferralHubAgreementTerms>
     */
    public static string $model = \App\Models\Application\ReferralHubAgreementTerms::class;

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

            BelongsTo::make('Referral Hub')
                ->nullable()
                ->searchable()
                ->withoutTrashed(),

            Text::make('Name')
                ->required()
                ->sortable()
                ->readonly(fn (NovaRequest $request) => ! $request->isCreateOrAttachRequest())
                ->showOnIndex()
                ->showOnDetail(),

            Boolean::make('Available')
                ->required()
                ->default(false),

            Trix::make('Content')
                ->required()
                ->readonly(fn (NovaRequest $request) => ! $request->isCreateOrAttachRequest())
                ->showOnDetail()
                ->alwaysShow(),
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
