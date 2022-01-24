<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Resolver
    |--------------------------------------------------------------------------
    |
    | The API's resolver is the class that works out the fully qualified
    | class name of adapters, schemas, authorizers and validators for your
    | resource types. We recommend using our default implementation but you
    | can override it here if desired.
    */
    'resolver' => \CloudCreativity\LaravelJsonApi\Resolver\ResolverFactory::class,

    /*
    |--------------------------------------------------------------------------
    | Root Namespace
    |--------------------------------------------------------------------------
    |
    | The root namespace for JSON API classes for this API. If `null`, the
    | namespace will default to `JsonApi` within your application's root
    | namespace (obtained via Laravel's `Application::getNamespace()`
    | method).
    |
    | The `by-resource` setting determines how your units are organised within
    | your root namespace.
    |
    | - true:
    |   - e.g. App\JsonApi\Posts\{Adapter, Schema, Validators}
    |   - e.g. App\JsonApi\Comments\{Adapter, Schema, Validators}
    | - false:
    |   - e.g. App\JsonApi\Adapters\PostAdapter, CommentAdapter}
    |   - e.g. App\JsonApi\Schemas\{PostSchema, CommentSchema}
    |   - e.g. App\JsonApi\Validators\{PostValidator, CommentValidator}
    |
    */
    'namespace' => 'App\JsonApi\V1',
    'by-resource' => true,

    /*
    |--------------------------------------------------------------------------
    | Resources
    |--------------------------------------------------------------------------
    |
    | Here you map the list of JSON API resources in your API to the actual
    | record (model/entity) classes they relate to.
    |
    | For example, if you had a `posts` JSON API resource, that related to
    | an Eloquent model `App\Post`, your mapping would be:
    |
    | `'posts' => App\Post::class`
    */
    'resources' => [
        'addresses'        => \App\Models\Application\Address::class,
        'applications'     => \App\Models\Application\Application::class,
        'approles'         => \App\Models\Application\Role::class,
        'assets'           => \App\Models\Application\Asset::class,
        'bids'             => \App\Models\Application\Bid::class,
        'bid-lenders'      => \App\Models\Application\BidLender::class,
        'boxes'            => \App\Models\Application\Box::class,
        'businesses'       => \App\Models\Application\Business::class,
        'expenses'         => \App\Models\Application\Expense::class,
        'fields'           => \App\Models\Application\Field::class,
        'groups'           => \App\Models\Application\Group::class,
        'leads'            => \App\Models\Application\Lead::class,
        'incomes'          => \App\Models\Application\Income::class,
        'liabilities'      => \App\Models\Application\Liability::class,
        'loans'            => \App\Models\Application\Loan::class,
        'locations'        => \App\Models\Application\Location::class,
        'occupancies'      => \App\Models\Application\Occupancy::class,
        'parts'            => \App\Models\Application\Part::class,
        'people'           => \App\Models\Application\Person::class,
        'purchases'        => \App\Models\Application\Purchase::class,
        'references'       => \App\Models\Application\Reference::class,
        'roles'            => \App\Role::class,
        'kinds'            => \App\Models\Application\Kind::class,
        'users'            => \App\User::class,
        'validations'      => \App\Models\Application\Validation::class,
        'validation-rules' => \App\Models\Application\ValidationRule::class,
        'visas'            => \App\Models\Application\Visa::class,
        'organisations'    => \App\Models\Application\Organisation::class,
        'themes'           => \App\Models\Application\Theme::class,
        'subs'             => \App\Models\Application\Sub::class,
        'calculations'     => \App\Models\Application\Calculation::class,
        'user-settings'    => \App\Models\Application\UserSetting::class,
        'quotes'           => \App\Models\Application\Quote::class,
        'quote-settings'   => \App\Models\Application\QuoteSetting::class,
        'softwares'        => \App\Models\Application\Software::class,
        'mappings'         => \App\Models\Application\Mapping::class,
        'mapping-results'  => \App\Models\Application\MappingResult::class,
        'file-notes'       => \App\Models\Application\FileNote::class,
        'terms'            => \App\Models\Application\Term::class,
        'term-groups'      => \App\Models\Application\TermGroup::class,
        'commitments'      => \App\Models\Application\Commitment::class,
        // 'user-preferences' => \App\UserPreference::class,
        'events'           => \App\Models\Application\Event::class,
        'event-logs'       => \App\Models\Application\EventLog::class,
        'lender-subs'       => \App\Models\Application\LenderSub::class,

        // aux
        'aux-plenti-people' => \App\Models\Application\Auxiliary\Plenti\Person::class,
        'aux-plenti-incomes' => \App\Models\Application\Auxiliary\Plenti\Income::class,
        'aux-plenti-loans' => \App\Models\Application\Auxiliary\Plenti\Loan::class,
        'aux-now-finance-expenses' => \App\Models\Application\Auxiliary\NowFinance\Expense::class,
        'aux-now-finance-incomes' => \App\Models\Application\Auxiliary\NowFinance\Income::class,

        // flex
        'blocks'        => \App\Models\Flex\Block::class,
        'components'    => \App\Models\Flex\Component::class,
        'flows'         => \App\Models\Flex\Flow::class,
        'flow-statuses' => \App\Models\Flex\FlowStatus::class,
        'layouts'       => \App\Models\Flex\Layout::class,
        'settings'      => \App\Models\Flex\Setting::class,
        'spaces'        => \App\Models\Flex\Space::class,
        'steps'         => \App\Models\Flex\Step::class,
        'step-statuses' => \App\Models\Flex\StepStatus::class,
        'subscriptions' => \App\Models\Flex\Subscription::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Eloquent
    |--------------------------------------------------------------------------
    |
    | Whether your JSON API resources predominantly relate to Eloquent models.
    | This is used by the package's generators.
    |
    | You can override the setting here when running a generator. If the
    | setting here is `true` running a generator with `--no-eloquent` will
    | override it; if the setting is `false`, then `--eloquent` is the override.
    |
    */
    'use-eloquent' => true,

    /*
    |--------------------------------------------------------------------------
    | URL
    |--------------------------------------------------------------------------
    |
    | The API's url, made up of a host, URL namespace and route name prefix.
    |
    | If a JSON API is handling an inbound request, the host will always be
    | detected from the inbound HTTP request. In other circumstances
    | (e.g. broadcasting), the host will be taken from the setting here.
    | If it is `null`, the `app.url` config setting is used as the default.
    | If you set `host` to `false`, the host will never be appended to URLs
    | for inbound requests.
    |
    | The name setting is the prefix for route names within this API.
    |
    */
    'url' => [
        'host' => null,
        'namespace' => 'api/v1/',
        'name' => 'api:v1:',
    ],

    /*
    |--------------------------------------------------------------------------
    | Controllers
    |--------------------------------------------------------------------------
    |
    | The default JSON API controller wraps write operations in transactions.
    | You can customise the connection for the transaction here. Or if you
    | want to turn transactions off, set `transactions` to `false`.
    |
    */
    'controllers' => [
        'transactions' => true,
        'connection' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Jobs
    |--------------------------------------------------------------------------
    |
    | Defines settings for the asynchronous processing feature. We recommend
    | referring to the documentation on asynchronous processing if you are
    | using this feature.
    |
    | Note that if you use a different model class, it must implement the
    | asynchronous process interface.
    |
    */
    'jobs' => [
        'resource' => 'queue-jobs',
        'model' => \CloudCreativity\LaravelJsonApi\Queue\ClientJob::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported JSON API Extensions
    |--------------------------------------------------------------------------
    |
    | Refer to the JSON API spec for information on supported extensions.
    |
    */
    'supported-ext' => null,

    /*
    |--------------------------------------------------------------------------
    | Encoding Media Types
    |--------------------------------------------------------------------------
    |
    | This defines the JSON API encoding used for particular media
    | types supported by your API. This array can contain either
    | media types as values, or can be keyed by a media type with the value
    | being the options that are passed to the `json_encode` method.
    |
    | These values are also used for Content Negotiation. If a client requests
    | via the HTTP Accept header a media type that is not listed here,
    | a 406 Not Acceptable response will be sent.
    |
    | If you want to support media types that do not return responses with JSON
    | API encoded data, you can do this at runtime. Refer to the
    | Content Negotiation chapter in the docs for details.
    |
    */
    'encoding' => [
        'application/vnd.api+json',
        'application/json', // FLEX1-660 - Dave note: added this to get around viper20 server issue.
    ],

    /*
    |--------------------------------------------------------------------------
    | Decoding Media Types
    |--------------------------------------------------------------------------
    |
    | This defines the media types that your API can receive from clients.
    | This array is keyed by expected media types, with the value being the
    | service binding that decodes the media type.
    |
    | These values are also used for Content Negotiation. If a client sends
    | a content type not listed here, it will receive a
    | 415 Unsupported Media Type response.
    |
    | Decoders can also be calculated at runtime, and/or you can add support
    | for media types for specific resources or requests. Refer to the
    | Content Negotiation chapter in the docs for details.
    |
    */
    'decoding' => [
        'application/vnd.api+json',
        'application/json', // FLEX1-660 - Dave note: added this to get around viper20 server issue.
    ],

    /*
    |--------------------------------------------------------------------------
    | Providers
    |--------------------------------------------------------------------------
    |
    | Providers allow vendor packages to include resources in your API. E.g.
    | a Shopping Cart vendor package might define the `orders` and `payments`
    | JSON API resources.
    |
    | A package author will define a provider class in their package that you
    | can add here. E.g. for our shopping cart example, the provider could be
    | `Vendor\ShoppingCart\JsonApi\ResourceProvider`.
    |
    */
    'providers' => [],

    /*
     * Schema Global Configs
     */

    'schema' => [
        'resource' => [
            'links' => false, // by default hide resource link
        ],
        'relationships' => [
            'show_self' => false, // by default, hide self links
            'show_related' => false, // by default, hide related links
        ],
    ],

];
