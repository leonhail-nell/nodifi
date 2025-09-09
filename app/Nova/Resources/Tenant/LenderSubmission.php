<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application\LenderSubmission as LenderSubmissionModel;
use App\Nodifi\Encryption\Encrypter;
use App\Nova\Resource;
use DOMDocument;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Code;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Storage;

/**
 * @mixin \App\Models\Application\LenderSubmission
 */
class LenderSubmission extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<LenderSubmissionModel>
     */
    public static $model = LenderSubmissionModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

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
        'id',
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
            BelongsTo::make('Application')->readonly(),
            Text::make('Lender', fn (LenderSubmissionModel $l) => $l->lender?->name)->readonly(),
            Boolean::make('Active')->readonly(),
            Text::make('Status')->readonly(),
            Date::make('Created At')->readonly()->filterable(),
            Date::make('Updated At')->readonly()->filterable(),

            ...$this->traces()
                ->filter(fn ($path) => Storage::has($path))
                ->map(function (string $path) {
                    $path = Str::of($path);
                    $filename = $path->basename()->beforeLast('.');
                    $extension = $path->afterLast('.');

                    $payload = App::make(Encrypter::class)->decryptString(Storage::get($path->toString()) ?: '');
                    $mode = match ($extension->toString()) {
                        'json' => 'application/json',
                        'xml' => 'application/xml',
                        default => null,
                    };

                    return Code::make("{$filename->toString()} payload", fn () => match ($extension->toString()) {
                        'json' => json_encode(json_decode($payload), JSON_PRETTY_PRINT),
                        'xml' => with(new DOMDocument(), function (DOMDocument $dom) use ($payload) {
                            $dom->preserveWhiteSpace = false;
                            $dom->formatOutput = true;

                            $dom->loadXML($payload);

                            return $dom->saveXML($dom->documentElement);
                        }),
                        default => match (true) {
                            ! is_null(json_decode($payload)) => json_encode(json_decode($payload), JSON_PRETTY_PRINT),
                            default => $payload
                        }
                    })
                        ->language($extension->toString())
                        ->options(['mode' => $mode])
                        ->readonly();
                })
                ->all(),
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
