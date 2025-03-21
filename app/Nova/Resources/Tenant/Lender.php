<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Nova\Resource;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\HasOne;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Http\Requests\NovaRequest;
use Storage;

class Lender extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Application\Lender>
     */
    public static string $model = \App\Models\Application\Lender::class;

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
        'name',
    ];

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()
                ->sortable()
                ->readonly(),

            Text::make('Name')
                ->sortable()
                ->required(),

            Text::make('Business Name')
                ->sortable(),

            Image::make('Logo', 'logo_url')
                ->disk('assets')
                ->store(function (Request $request) {
                    /** @var UploadedFile $file */
                    $file = $request->file('logo_url');

                    return [
                        'logo_url' => $file->storePubliclyAs('logos', $file->getClientOriginalName(), [
                            'disk' => 'assets',
                        ]),
                    ];
                })->preview(function (?string $value) {
                    return $value ? Storage::disk('assets')->url($value) : null;
                }),

            URL::make('Website URL')
                ->required(),

            Boolean::make('Active')
                ->filterable(),

            Boolean::make('On Panel')
                ->filterable()
                ->default(false)
                ->readonly(),

            Boolean::make('Show on Privacy')
                ->filterable()
                ->default(false),

            BelongsToMany::make('Group', 'groups')
                ->nullable(),

            HasOne::make('Address'),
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
