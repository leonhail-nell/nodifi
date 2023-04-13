<?php

namespace App\Nova;

use App\Models\Central\LenderFacet as LenderFacetModel;
use Illuminate\Support\Str;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;

class Facet extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<LenderFacetModel>
     */
    public static $model = LenderFacetModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'type';

    /**
     * Indicates if the resource should be displayed in the sidebar.
     *
     * @var bool
     */
    public static $displayInNavigation = false;

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [];

    /**
     * Get the fields displayed by the resource.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            BelongsTo::make('Lender'),
            Select::make('Applicant Type')->options([
                'Consumer' => 'Consumer',
                'Commercial' => 'Commercial',
            ]),
            Select::make('Loan Type')->options([
                'Secured' => 'Secured',
                'Unsecured' => 'Unsecured',
            ]),
            Select::make('Type')->options(Facet::pluck('type')->unique()->mapWithKeys(fn ($value) => [$value => Str::title(Str::replace('-', ' ', $value))]))->displayUsingLabels(),
            Text::make('Label'),
            Trix::make('Summary'),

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
        return [];
    }
}
