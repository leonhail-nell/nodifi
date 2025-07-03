<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\AuState;
use App\Enums\Platform;
use App\Models\Application as Models;
use App\Nova\Resource;
use App\Rules\Abn;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Email;
use Laravel\Nova\Fields\Hidden;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Panel;

/**
 * @mixin \App\Models\Application\Group
 */
class IntroducerGroup extends Resource
{
    public static $model = Models\Group::class;

    public static $title = 'name';

    public static $search = [
        'id', 'name', 'nodificrm_id', 'abn', 'phone', 'email',
    ];

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\App\Models\Application\Group>  $query
     */
    public static function indexQuery(NovaRequest $request, $query)
    {
        return $query->introducer();
    }

    public function title()
    {
        return "{$this->name} ({$this->destinationGroup?->name})";
    }

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Hidden::make('CRM', 'crm')->default(fn () => null),

            Text::make('NodifiCRM ID')
                ->required()
                ->sortable(),

            Text::make('Name')
                ->required()
                ->sortable(),

            BelongsTo::make('Destination Group', resource: Group::class)
                ->help('The broker group this introducer group will send referrals to')
                ->relatableQueryUsing(
                    fn (NovaRequest $request, Builder $query) => $query->active()->whereNull('destination_group_id')
                )
                ->searchable(),

            Boolean::make('Active')->filterable()->default(true),

            Hidden::make('Platform')->default(fn () => Platform::IntroducerPortal),

            Text::make('SMS Sender Name', 'sms_from_name')
                ->hideFromIndex()
                ->sortable(),

            DateTime::make('Created At')
                ->readonly()
                ->onlyOnDetail()
                ->filterable(),

            DateTime::make('Updated At')
                ->readonly()
                ->onlyOnDetail()
                ->filterable(),

            Panel::make('Business Details', [
                Text::make('ABN')
                    ->rules([new Abn()]),

                Text::make('Phone'),

                Email::make('Email'),
            ]),

            Panel::make('Address Details', [
                Text::make('Address'),

                Text::make('Suburb'),

                Select::make('State')
                    ->filterable()
                    ->options(array_flip(AuState::options())),

                Text::make('Postcode'),
            ]),

            Panel::make('Bank Details', [
                Text::make('Account Name')->hideFromIndex(),

                Text::make('BSB Number')->hideFromIndex(),

                Text::make('Account Number')->hideFromIndex(),
            ]),

            BelongsToMany::make('Introducer Users'),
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
