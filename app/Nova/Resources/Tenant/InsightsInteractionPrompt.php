<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Insights\Enums\Insight;
use App\Nova\Resource;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Markdown;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class InsightsInteractionPrompt extends Resource
{
    /**
     * @var class-string<\App\Models\Application\InsightsInteractionPrompt>
     */
    public static $model = \App\Models\Application\InsightsInteractionPrompt::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'display_name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
        'name',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @return array<int, \Laravel\Nova\Fields\Field>
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Select::make('Insight')
                ->options(Insight::class)
                ->immutable(fn (NovaRequest $request) => ! $request->isCreateOrAttachRequest()),

            Text::make('Name')
                ->sortable()
                ->immutable(fn (NovaRequest $request) => ! $request->isCreateOrAttachRequest())
                ->rules('required', 'max:255'),

            Number::make('Version')
                ->sortable()
                ->default(1)
                ->immutable(),

            Markdown::make('Prompt')
                ->immutable(fn (NovaRequest $request) => ! $request->isCreateOrAttachRequest())
                ->showOnDetail()
                ->alwaysShow(),
        ];
    }

    public function replicate()
    {
        return tap(parent::replicate(), function (InsightsInteractionPrompt $resource) {
            /** @var \App\Models\Application\InsightsInteractionPrompt $prompt */
            $prompt = $resource->model();

            $prompt->version = $prompt->insight($prompt->insight)->count() + 1;
        });
    }

    /**
     * Get the cards available for the resource.
     *
     * @return array<int, \Laravel\Nova\Card>
     */
    public function cards(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @return array<int, \Laravel\Nova\Filters\Filter>
     */
    public function filters(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @return array<int, \Laravel\Nova\Lenses\Lens>
     */
    public function lenses(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @return array<int, \Laravel\Nova\Actions\Action>
     */
    public function actions(NovaRequest $request): array
    {
        return [];
    }
}
