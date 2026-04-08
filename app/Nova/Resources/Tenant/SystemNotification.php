<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\Crm;
use App\Enums\NotificationType;
use App\Enums\Platform;
use App\Nova\Resource;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Outl1ne\MultiselectField\Multiselect;

class SystemNotification extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\SystemNotification>
     */
    public static string $model = \App\Models\SystemNotification::class;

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
        'description',
    ];

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()
                ->sortable(),

            Text::make('Title')
                ->required()
                ->rules('required', 'string', 'max:255'),

            Textarea::make('Description')
                ->required()
                ->rules('required', 'string'),

            Select::make('Severity')
                ->required()
                ->options(array_flip(NotificationType::options()))
                ->rules('required'),

            Multiselect::make('Platforms')
                ->nullable()
                ->options(collect(Platform::cases())->mapWithKeys(
                    fn (Platform $platform) => [$platform->value => $platform->value]
                )->all())
                ->saveAsJSON(),

            Multiselect::make('CRMs', 'crms')
                ->nullable()
                ->options(collect(Crm::cases())->mapWithKeys(
                    fn (Crm $crm) => [$crm->value => $crm->toLabel()]
                )->all())
                ->saveAsJSON(),

            DateTime::make('Start Date')
                ->required()
                ->rules('required', 'date')
                ->sortable(),

            DateTime::make('End Date')
                ->nullable()
                ->rules('nullable', 'date', 'after:start_date')
                ->sortable(),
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
