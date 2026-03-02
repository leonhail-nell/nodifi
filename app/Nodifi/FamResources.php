<?php

declare(strict_types=1);

namespace App\Nodifi;

/**
 * FAM Resource Constants
 *
 * Provides resource name constants and reference prefix lookup for FAM-based resources.
 * This is a slimmed-down replacement for App\Http\Helpers\JsonApi\Resources, retaining
 * only what is needed outside the JSON:API context.
 */
final class FamResources
{
    public const CORE = ['users', 'roles', 'organisations', 'groups'];

    public const FAM = [
        'addresses', 'assets', 'boxes',
        'businesses', 'expenses', 'incomes', 'liabilities',
        'loans', 'locations', 'occupancies', 'parts',
        'people', 'purchases', 'references', 'bids', 'bid-lenders',
        'leads', 'assister-submissions', 'lender-submissions',
    ];

    public const FAM_SYSTEM = [
        'subs', 'user-settings', 'mapping-results',
    ];

    public const FAM_REFERENCE = [
        'fields', 'kinds', 'themes',
        'validation-rules', 'visas', 'assisters',
        'lenders', 'lender-quote-algorithms',
    ];

    public const FAM_FIXED = [
        'commitments', 'file-notes',
    ];

    public const FLEX = [
        'blocks',
        'components',
        'flows',
        'layouts',
        'settings',
        'spaces',
        'steps',
        'subscriptions',
    ];

    /**
     * Get the reference prefix for a given resource name
     */
    public static function getReferencePrefix(string $name): ?string
    {
        $config = config($configPath = "models.tenants.{$name}");

        throw_unless(filled($config), "Resource [{$name}] not found in config.");

        return config("{$configPath}.reference_prefix");
    }
}
