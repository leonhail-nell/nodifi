<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application\Application as ApplicationModel;
use App\Nova\Resource;
use Laravel\Nova\Fields\Code;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Application extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<ApplicationModel>
     */
    public static $model = ApplicationModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'guid';

    /**
     * Indicates if the resource should be displayed in the sidebar.
     *
     * @var bool
     */
    public static $displayInNavigation = true;

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'guid', 'owner',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $requests
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),
            Text::make('GUID')->readonly()->filterable(),
            Text::make('Owner', fn (ApplicationModel $a) => $a->owner?->name)->readonly()->filterable(),
            Text::make('Group', fn (ApplicationModel $a) => $a->group?->name)->readonly()->filterable(),
            Text::make('Status')->readonly()->filterable(),
            Text::make('Target')->readonly()->filterable(),
            Text::make('External Reference', 'source_external_reference')->readonly(),
            Text::make('Lead Source', fn (ApplicationModel $a) => $a->lead?->form),
            Code::make('Lixi', fn (ApplicationModel $a) => json_encode(json_decode($a->lixiPayload()), JSON_PRETTY_PRINT))->showOnDetail(fn () => ! is_null($this->resource->lixiId()))->readonly()->json(),
            Date::make('Created At')->readonly()->filterable(),
            Date::make('Updated At')->readonly()->filterable(),
            HasMany::make('Lender Submissions'),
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
