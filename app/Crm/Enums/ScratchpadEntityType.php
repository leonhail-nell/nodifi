<?php

declare(strict_types=1);

namespace App\Crm\Enums;

use App\ApplicationForms\Middleware\AuthorizeApplicationForms;
use App\Crm\Http\Middleware\AuthorizeCrmEntity;
use App\Crm\Http\Middleware\RequireCrmAccess;
use App\Models\Application\Application;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Illuminate\Database\Eloquent\Model;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ScratchpadEntityType: string
{
    use Values;

    case Individuals = 'individuals';

    case Organisations = 'organisations';

    case Applications = 'applications';

    case Collections = 'collections';

    /**
     * Get the regex pattern for route constraints.
     */
    public static function routePattern(): string
    {
        return implode('|', self::values());
    }

    /**
     * Get the route parameter name for this entity type.
     *
     * This maps to what existing middleware expects from $request->route().
     */
    public function routeParam(): string
    {
        return match ($this) {
            self::Individuals => 'individual',
            self::Organisations => 'organisation',
            self::Applications => 'application',
            self::Collections => 'collection',
        };
    }

    /**
     * Resolve the entity from the given ID.
     *
     * Applications use GUID, CRM entities use snowflake ID.
     */
    public function resolve(string $entityId): Model
    {
        return match ($this) {
            self::Applications => Application::where('guid', $entityId)->firstOrFail(),
            self::Individuals => Individual::findOrFail($entityId),
            self::Organisations => Organisation::findOrFail($entityId),
            self::Collections => Collection::findOrFail($entityId),
        };
    }

    /**
     * Get the middleware stack to run for this entity type.
     *
     * CRM entities: RequireCrmAccess → AuthorizeCrmEntity
     * Applications: AuthorizeApplicationForms
     *
     * @return array<int, string|class-string>
     */
    public function middleware(): array
    {
        return match ($this) {
            self::Individuals => [
                RequireCrmAccess::class,
                AuthorizeCrmEntity::class.':'.Individual::class,
            ],
            self::Organisations => [
                RequireCrmAccess::class,
                AuthorizeCrmEntity::class.':'.Organisation::class,
            ],
            self::Collections => [
                RequireCrmAccess::class,
                AuthorizeCrmEntity::class.':'.Collection::class,
            ],
            self::Applications => [
                AuthorizeApplicationForms::class,
            ],
        };
    }
}
