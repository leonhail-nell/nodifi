<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Actions\Lenders\UploadLenderLogo;
use App\Enums\LenderSlug;
use App\Models\Application\Address;
use App\Nova\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Panel;

/**
 * @mixin \App\Models\Application\Lender
 */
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
     * @param  \App\Models\Application\Lender  $model
     */
    public static function afterCreate(NovaRequest $request, $model): void
    {
        self::afterUpdate($request, $model);
    }

    /**
     * @param  \App\Models\Application\Lender  $model
     */
    public static function afterUpdate(NovaRequest $request, $model): void
    {
        if ($request->hasFile('logo_url')) {
            app(UploadLenderLogo::class)(
                logo: $request->file('logo_url'),
                lender: $model,
            );
        }

        if ($request->anyFilled([
            'street_number',
            'street_name',
            'street_type',
            'suburb',
            'state',
            'postcode',
            'country',
        ])) {
            $model
                ->address()
                ->associate(tap($model->address ?: Address::create())->update([
                    'street_number' => $request->input('street_number'),
                    'street_name' => $request->input('street_name'),
                    'street_type' => $request->input('street_type'),
                    'suburb' => $request->input('suburb'),
                    'state' => $request->input('state'),
                    'postcode' => $request->input('postcode'),
                    'country' => $request->input('country'),
                ]))
                ->save();
        }
    }

    public function title()
    {
        return "{$this->name} ({$this->slug})";
    }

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
                ->rules('required')
                ->required(),

            Text::make('Slug')
                ->sortable()
                ->immutable()
                ->dependsOnCreating('name', function (Text $field, NovaRequest $request, FormData $form) {
                    $field->setValue($form->string('name')->slug());
                }),

            Text::make('Business Name')
                ->required()
                ->rules('required')
                ->sortable(),

            Image::make('Logo', 'logo_url')
                ->store(fn () => [])
                ->rules([File::image()->max('512kb')])
                ->acceptedTypes('image/svg+xml,image/png')
                ->hideFromIndex()
                ->preview(fn () => filled($this->logo_url)
                    ? Storage::url($this->logo_url)
                    : null
                )
                ->deletable(false)
                ->disableDownload(),

            URL::make('Website URL')
                ->rules('required')
                ->required(),

            Boolean::make('Active')
                ->filterable(),

            Boolean::make('On Panel')
                ->filterable()
                ->default(false)
                ->readonly(),

            BelongsToMany::make('Group', 'groups')
                ->nullable(),

            Panel::make('Address', [
                Text::make('Street Number', resolveCallback: fn () => $this->address?->street_number ?: '')
                    ->hideFromIndex()
                    ->readonly(fn () => filled(LenderSlug::tryFromNull($this->slug)))
                    ->help(LenderSlug::tryFromNull($this->slug) ? 'This field is not editable as this lender is managed by internal processes.' : '')
                    ->fillUsing(fn () => []),
                Text::make('Street Name', resolveCallback: fn () => $this->address?->street_name ?: '')
                    ->hideFromIndex()
                    ->readonly(fn () => filled(LenderSlug::tryFromNull($this->slug)))
                    ->help(LenderSlug::tryFromNull($this->slug) ? 'This field is not editable as this lender is managed by internal processes.' : '')
                    ->fillUsing(fn () => []),
                Text::make('Street Type', resolveCallback: fn () => $this->address?->street_type ?: '')
                    ->hideFromIndex()
                    ->readonly(fn () => filled(LenderSlug::tryFromNull($this->slug)))
                    ->help(LenderSlug::tryFromNull($this->slug) ? 'This field is not editable as this lender is managed by internal processes.' : '')
                    ->fillUsing(fn () => []),
                Text::make('Suburb', resolveCallback: fn () => $this->address?->suburb ?: '')
                    ->hideFromIndex()
                    ->readonly(fn () => filled(LenderSlug::tryFromNull($this->slug)))
                    ->help(LenderSlug::tryFromNull($this->slug) ? 'This field is not editable as this lender is managed by internal processes.' : '')
                    ->fillUsing(fn () => []),
                Text::make('State', resolveCallback: fn () => $this->address?->state ?: '')
                    ->hideFromIndex()
                    ->readonly(fn () => filled(LenderSlug::tryFromNull($this->slug)))
                    ->help(LenderSlug::tryFromNull($this->slug) ? 'This field is not editable as this lender is managed by internal processes.' : '')
                    ->fillUsing(fn () => []),
                Text::make('Postcode', resolveCallback: fn () => $this->address?->postcode ?: '')
                    ->hideFromIndex()
                    ->readonly(fn () => filled(LenderSlug::tryFromNull($this->slug)))
                    ->help(LenderSlug::tryFromNull($this->slug) ? 'This field is not editable as this lender is managed by internal processes.' : '')
                    ->fillUsing(fn () => []),
                Text::make('Country', resolveCallback: fn () => $this->address?->country ?: '')
                    ->hideFromIndex()
                    ->readonly(fn () => filled(LenderSlug::tryFromNull($this->slug)))
                    ->help(LenderSlug::tryFromNull($this->slug) ? 'This field is not editable as this lender is managed by internal processes.' : '')
                    ->fillUsing(fn () => []),
            ]),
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
