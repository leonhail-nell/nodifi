<?php

namespace App\Nova;

use App\Models\Central\LenderContact as LenderContactModel;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Email;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Outl1ne\MultiselectField\Multiselect;

class LenderContact extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<LenderContactModel>
     */
    public static $model = LenderContactModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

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
            BelongsTo::make('Lender'),
            Select::make('Type')->options([
                'Individual' => 'Individual',
                'Broker Support' => 'Broker Support',
                'Customer Support' => 'Customer Support',
            ])->displayUsingLabels(),
            Text::make('Name'),
            Email::make('Email'),
            Text::make('Phone'),
            Text::make('Position')->hide()->rules('sometimes')->dependsOn('type', function (Text $field, NovaRequest $request, FormData $formData) {
                if ($formData->get('type') == 'Individual') {
                    $field->show();
                }
            }),
            Multiselect::make('State')->options([
                'National' => 'National',
                'SA' => 'SA',
                'WA' => 'WA',
                'NSW' => 'NSW',
                'VIC' => 'VIC',
                'TAS' => 'TAS',
                'QLD' => 'QLD',
                'ACT' => 'ACT',
                'NT' => 'NT',
            ])->hide()->rules('sometimes')->dependsOn('type', function (Multiselect $field, NovaRequest $request, FormData $formData) {
                if ($formData->get('type') == 'individual') {
                    $field->show();
                }
            }),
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
