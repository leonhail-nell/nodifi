<?php

declare(strict_types=1);

namespace App\Nova\Resources\Knowledge;

use App\Models\Knowledge\LenderContact as LenderContactModel;
use App\Nova\Resource;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Email;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\MultiSelect;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Maatwebsite\LaravelNovaExcel\Actions\DownloadExcel;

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
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make('id')->sortable(),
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
            MultiSelect::make('State')->options([
                'National' => 'National',
                'SA' => 'SA',
                'WA' => 'WA',
                'NSW' => 'NSW',
                'VIC' => 'VIC',
                'TAS' => 'TAS',
                'QLD' => 'QLD',
                'ACT' => 'ACT',
                'NT' => 'NT',
            ])->hide()->rules('sometimes')->dependsOn('type', function (MultiSelect $field, NovaRequest $request, FormData $formData) {
                if ($formData->get('type') == 'Individual') {
                    $field->show();
                }
            }),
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
            (new DownloadExcel())->withHeadings(),
        ];
    }
}
