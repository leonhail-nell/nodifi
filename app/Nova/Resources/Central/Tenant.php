<?php

declare(strict_types=1);

namespace App\Nova\Resources\Central;

use App\Nova\Actions\Tenants\Delete;
use App\Nova\Actions\Tenants\Flex;
use App\Nova\Actions\Tenants\Migrate;
use App\Nova\Actions\Tenants\Refresh;
use App\Nova\Actions\Tenants\Seed;
use App\Nova\Resource;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Tenant extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Tenant>
     */
    public static $model = \App\Tenant::class;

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
        'id', 'name',
    ];

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Name'),
            HasMany::make('Domains', resource: Domain::class),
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
        return [
            Migrate::make(),
            Seed::make(),
            Flex::make(),
            Refresh::make(),
            Delete::make(),
        ];
    }
}
