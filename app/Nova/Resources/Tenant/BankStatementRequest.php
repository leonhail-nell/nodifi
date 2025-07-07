<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\BankStatements\Enums\StatementPeriod;
use App\Models\Application as Models;
use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Http\Requests\NovaRequest;

class BankStatementRequest extends Resource
{
    public static $model = Models\BankStatementRequest::class;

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
            BelongsTo::make('Application', 'application', Application::class)
                ->readonly(),
            Text::make('Callbacks Recieved', fn ($model) => $model->callbacks->count())
                ->readonly()
                ->sortable()
                ->showOnDetail(false),
            Text::make('Recipient', fn ($model) => $model->recipient->display_name)
                ->readonly(),
            Text::make('Statement Period', fn ($model) => sprintf('%s Days', $model->statement_period->value))
                ->readonly()
                ->showOnIndex(false),
            Text::make('Referral Code', fn ($model) => match ($model->statement_period) {
                StatementPeriod::NinetyDays => config('services.bank_statements.multibank.referral_code_90_days'),
                StatementPeriod::OneHundredAndEightyDays => config('services.bank_statements.multibank.referral_code_180_days'),
                StatementPeriod::ThreeHundredAndSixtyFiveDays => config('services.bank_statements.multibank.referral_code_365_days'),
                default => 'N/A',
            })
                ->readonly()
                ->showOnIndex(false),
            Text::make('Subjects', fn ($model) => $model
                ->individuals
                ->merge($model->businesses)
                ->map->display_name
                ->join(', ')
            )
                ->readonly(),
            Boolean::make('Is Revoked')
                ->readonly()
                ->showOnIndex(false),
            Boolean::make('Via SMS')
                ->readonly()
                ->showOnIndex(false),
            URL::make('Client URL', fn ($model) => $model->link)
                ->readonly()
                ->showOnIndex(false),
            Date::make('Expires At')
                ->readonly()
                ->sortable(),
            Date::make('Created At')
                ->readonly()
                ->sortable(),
            HasMany::make('Callbacks', resource: BankStatementCallback::class)
                ->showOnIndex(false)
                ->readonly(),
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
