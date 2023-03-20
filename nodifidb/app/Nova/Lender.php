<?php

namespace App\Nova;

use App\Models\Central\Lender as LenderModel;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Outl1ne\MultiselectField\Multiselect;
use Stepanenko3\NovaJson\JSON;

class Lender extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<LenderModel>
     */
    public static $model = LenderModel::class;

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
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:255'),
            Multiselect::make('Applicant Types')->options([
                'Consumer' => 'Consumer',
                'Commercial' => 'Commercial',
            ]),
            Multiselect::make('Loan Types')->options([
                'Secured' => 'Secured',
                'Unsecured' => 'Unsecured',
            ]),
            JSON::make('Categories', [
                Boolean::make('Subprime')->hideFromIndex(),
                Boolean::make('Midprime')->hideFromIndex(),
                Boolean::make('Prime')->hideFromIndex(),
            ]),
            Text::make('Box Folder ID')->help('The ID of the Box Folder for Lender Hub Documents.'),
            HasMany::make('Lender Contacts', 'contacts'),
            HasMany::make('Facets'),
            Boolean::make('Centrelink Only'),
            Date::make('Active From'),
            Date::make('Active To'),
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
