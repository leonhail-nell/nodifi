<?php

declare(strict_types=1);

namespace App\Nova\Resources\Passport;

use App\Models\Passport\Token;
use App\Nova\Actions\Tenants\RevokeAPIToken;
use App\Nova\Filters\ExpiredTokenFilter;
use App\Nova\Filters\RevokedTokenFilter;
use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Card;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Filters\Filter;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Lenses\Lens;

class PersonalAccessToken extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<Token>
     */
    public static string $model = Token::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'API Tokens';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',
    ];

    public static function authorizedToCreate(Request $request)
    {
        return false;
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        return $query
            ->whereHas('client', function ($q) {
                $q->where('personal_access_client', true);
            })
            ->orderByDesc('created_at');
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @return array<int, Field>
     */
    public function fields(NovaRequest $request): array
    {
        return [
            Text::make('Name'),

            Text::make('Scopes'),

            DateTime::make('Created At'),

            DateTime::make('Expires At'),

            Boolean::make('Revoked', 'revoked'),
        ];
    }

    /**
     * Get the cards available for the resource.
     *
     * @return array<int, Card>
     */
    public function cards(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @return array<int, Filter>
     */
    public function filters(NovaRequest $request): array
    {
        return [
            new RevokedTokenFilter(),
            new ExpiredTokenFilter(),
        ];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @return array<int, Lens>
     */
    public function lenses(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @return array<int, Action>
     */
    public function actions(NovaRequest $request): array
    {
        return [
            RevokeAPIToken::make()
                ->confirmText('Are you sure you want to revoke this token?')
                ->confirmButtonText('Revoke')
                ->cancelButtonText('Cancel'),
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
