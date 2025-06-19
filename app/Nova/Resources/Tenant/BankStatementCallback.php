<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application;
use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Code;
use Laravel\Nova\Fields\Date;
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
            Text::make('Referral Code')
                ->readonly()
                ->filterable(),
            Code::make('Raw Data', fn ($model) => json_encode(json_decode($model->raw_data), JSON_PRETTY_PRINT))
                ->showOnIndex(false)
                ->readonly()
                ->json(),
            Date::make('Created At')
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
