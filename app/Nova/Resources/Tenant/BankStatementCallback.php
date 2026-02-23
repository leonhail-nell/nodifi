<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application;
use App\Nova\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class BankStatementCallback extends Resource
{
    public static $model = Application\BankStatementCallback::class;

    public static $title = 'id';

    public static $displayInNavigation = true;

    public static $search = [
        'id',
    ];

    public static function authorizedToCreate(Request $request)
    {
        return false;
    }

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()
                ->sortable(),
            BelongsTo::make('Bank Statement Request')
                ->sortable(),
            Text::make('Bank Statement Request Recipient', fn ($model) => $model->bankStatementRequest?->recipient->display_name)
                ->readonly(),
            Text::make('Referral Code')
                ->readonly()
                ->filterable(),
            Text::make('Number of Files', fn ($model) => count(Storage::files($model->storageDirectory())))
                ->showOnDetail(false)
                ->readonly()
                ->filterable(),
            Text::make('Files', fn ($model) => collect(Storage::files($model->storageDirectory()))
                ->map(fn ($file) => vsprintf('<a target="_blank" href="%s">%s</a>', [
                    Storage::temporaryUrl($file, now()->addMinutes(1)),
                    Str::afterLast($file, '/'),
                ]))
                ->join('<br />')
            )
                ->readonly()
                ->showOnIndex(false)
                ->asHtml(),
            DateTime::make('Created At')
                ->readonly()
                ->sortable(),
        ];
    }

    public function authorizedToDelete(Request $request)
    {
        return false;
    }

    public function authorizedToUpdate(Request $request)
    {
        return false;
    }

    public function authorizedToReplicate(Request $request)
    {
        return false;
    }
}
