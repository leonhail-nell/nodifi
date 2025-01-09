<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Nova\Resource;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Formula extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Application\Formula>
     */
    public static $model = \App\Models\Application\Formula::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'title';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'title',
        'subtitle',
        'description',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()
                ->asBigInt(),

            Text::make('Title')
                ->sortable(),

            Text::make('Subtitle')
                ->sortable(),

            Text::make('Formula')
                ->sortable(),

            Boolean::make('Active')
                ->sortable(),
        ];
    }
}
