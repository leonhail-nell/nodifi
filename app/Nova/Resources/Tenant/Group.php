<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\Crm;
use App\Models\Application as Models;
use App\Nova\Resource;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Group extends Resource
{
    public static $model = Models\Group::class;

    public static $title = 'name';

    public static $search = [
        'id', 'name',
    ];

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Text::make('Name')
                ->sortable(),

            Select::make('CRM')
                ->options(array_flip(Crm::options()))
                ->displayUsingLabels()
                ->nullable()
                ->searchable()
                ->sortable(),

            Text::make('MyCRM ID')
                ->sortable(),

            Text::make('Name')
                ->sortable(),

            Select::make('Enterprise', 'enterprise_id')
                ->nullable()
                ->options(Models\Group::enterprise()->pluck('name', 'enterprise_id')),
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
