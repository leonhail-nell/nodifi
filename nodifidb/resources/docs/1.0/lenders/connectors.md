- [Connectors](#connectors)
  - [Credential Encryption](#credential-encryption)
- [Connector Types](#connector-types)
- [Credentials Object](#credentials-object)
- [Lender-specific credentials](#lender-specific-credentials)
  - [Creating a new Credentials object](#creating-new-credentials)
  - [Supported Lenders](#supported-lenders)

# Lender Connectors

Lender Connectors are the Nodifi platform's concept for encapsulating credentials to lender APIs.

They provide a typed interface to the underlying structure, and can be resolved for different use cases, providing a robust programming interface, and ensuring accuracy of the data being accessed.

<a name="connectors"></a>
## Connectors

Connectors are owned by users of the Nodifi platform, have a 1:1 mapping for [connector types](#connector-types), and store API credentials encrypted on a per-tenant basis.

<a name="credential-encryption"></a>
### Credential encryption

In order to protect user credentials, whilst still allowing the Nodifi platform to use these credentials to make API requests to lender platforms on behalf of our users, the credentials are encrypted on a per-tenant basis.

To provide protection between tenants, the credentials are encrypted using a tenant-specific key. Whilst every effort is made to secure application data, the unlikely event of connector credentials leaking between tenants means that they will not be able to be decrypted.

In addition, the per-tenant encryption key is encrypted using the Nodifi platform application key. In doing so, should a tenant's database become compromised, the credentials will remain protected given that the encryption key is useless without the application key.

Whilst a risk does exist that the application key and database may be compromised simultaneously, the event is deemed extremely low risk.

Credentials - stored in the connector's `settings` field - are automatically encrypted on save, and only decrypted when accessed. To prevent acccidental leakage of the keys, the `settings` field is added to the model's `$hidden` array, ensuring that it isn't inadvertenly displayed in a call to `toArray` or `toJson`.

> {warning}
> Direct access to the `$connector->settings` property _will_ decrypt the key, so care should be taken when returning this value for debugging or in API resources.

<a name="connector-types"></a>
## Connector Types

Connector types map between Lender Quote Algorithms and the lender [connectors](#connectors) themselves.

They provide an overview of the APIs supported on the Nodifi platform, and allow enabling ior disabling of integrations on a per-tenant basis.

Connector Types are typically added alongside new lender API integrations. Ensure that the corresponding `lender_quote_algorithm_slug` is set when adding the new connector type to the `ConnectorTypesSeeder`.

<a name="credentials-object"></a>
## Credentials object

For direct lender submission, there should be a corresponding credentials object that extends from `App\Nodifi\Lenders\Credentials\Credentials`.

This class also provides several named constructors that are useful for various use cases. These are listed below in order of likelihood of use.

### `forApplication(\App\Models\Application\Application $application)`

Handles resolving a credentials instance for the applications selected lender.

This takes into account the application target, using Nodifi's platform defaults for an `Assister` application, and the application owner's credentials for a `Lender` application.

For `Assister` applications, when a default is missing, a `CredentialsException` will be thrown.

For `Lender` applications, when the application owner does not have an active connector, a `CredentialsException` will be thrown.

### `defaultFor(\App\Models\Application\LenderQuoteAlgorithm|string $lenderQuoteAlgorithm)`

Handles resolving the Nodifi platform defaults for the given `$lenderQuoteAlgorithm`. This may be passed to the method as either an `\App\Models\Application\LenderQuoteAlgorithm` instance, or the corresponding slug.

This slug is then mapped to a corresponding `ConnectorType` and will resolve the default credentials.

Defaults must be added to the `$types` map within the abstract `Credentials` object, mapping the `ConnectorType.slug` to the corresponding [supported lender](#supported-lenders).

### `fromConnector(\App\Models\Application\Connector $connector)`

Handles the resolving the credentials from a loaded `\app\Models\Application\Connector` instance.

<a name="lender-specific-credentials"></a>
## Lender-specific credentials

If you need to resolve a set of default credentials for a specific lender, you may call the static `default` method on the relevant class.

A lender-specific credentials object must provide a `default(): self` method, responsible for resolving the Nodifi platform's default values for the given lender.

In addition, a `rules(): array` should be specified, in order to validate all required fields are present when instantiating a new instance.

For ease of use, you may pass a key-value array to the class constructor. The keys will be mapped as their snake-cased counterparts to the `$credentials` array along with their values. 

You must also add protected properties for the camel-cased keys and `@property-read` docblock definitions for the credentials, given that PHP 7.4 does not support readonly properties.

<a name="creating-new-credentials"></a>
### Creating a new `Credentials` object

Putting this all together into concrete terms, say we want to add a new `Credentials` implementation for Nakatomi Financial.

Nakatomi requires an `api-token`.

First, add the default values to `config/services.php`.

```php
return [
  // ...

  'nakatomi-financial' => [
    'api-token' => env('NAKATOMI_FINANCIAL_API_TOKEN', 'the-secret-default'),
  ],

];
```

Update the `data()` collection in the `ConnectorTypesSeeder` and run the seeder across the relevant tenants:

```php
private function data(): Collection
{
  return collect([
    // ...

    [
      'id' => <last_id> + 1,
      'slug' => 'connector-nakatomi-financial',
      'lender_quote_algorithm_slug' => 'api-asset-nakatomi',
      'name' => 'Nakatomi Financial Services',
      'description' => 'Submit an application to Nakatomi Financial Services',
    ],

  ]);
}
```

Next, create the new credentials class.

```php
<?php

namespace App\Nodifi\Lenders\Credentials;

use Illuminate\Support\Arr;

/**
 * @property-read  ?string $apiToken
 */
class NakatomiFinancial extends Credentials
{
  protected ?string $apiToken;

  public static function default(): self
  {
    return static::make(Arr::only(config('services.nakatomi-financial'), [
      'api-token',
    ]));
  }

  public function rules(): array
  {
    return [
      'api-token' => ['required'],
    ];
  }
}
```

Add a constant for the connector type slug to the `ConnectorType` model, sorted alphabetically for readability.

```php
class ConnectorType extends Model
{
  public const NAKATOMI_FINANCIAL = 'connector-nakatomi-financial';

  public const NOW_FINANCE = 'connector-now-finance';

  // ..
}
```

And lastly, add the new credential object to the `$types` map in the `abstract Credentials` class, sorted alphabetically for readability.

```php
use App\Nodifi\Lenders\Credentials\NakatomiFinancial;

abstract class Credentials
{
  // ..

  private static array $types = [
    ConnectorType::NAKATOMI_FINANCIAL => NakatomiFinancial::class,
    ConnectorType::NOW_FINANCE => NowFinance::class,
    // ..
  ];
}
```

You now have access to this [credentials object](#credentials-object) as outlined.

```php
use App\Nodifi\Lenders\Credentials;

// Defaults
$credentials = Credentials::defaultFor('api-asset-nakatomi');
$credentials->apiKey; // the-secret-default

// For a connector
$credentials = Credentials::forConnector(
  $user = App\User::query()
    ->whereHas('ownedConnectors', fn ($q) => $q->where('slug', 'connector-nakatomi-financial'))
    ->first()
);
$credentials->apiKey; // nakatomi-financial-customer

// For an assister application
$credentials = Credentials::forApplication(
  Application::query()
    ->whereHas('loan', fn ($q) => $q->where('selected_lender_quote_algorithm', 'api-asset-nakatomi'))
    ->firstWhere('target', ApplicationTarget::assister())
);
$credentials->apiKey; // the-secret-default

// For a lender-direct application
$credentials = Credentials::forApplication(
  Application::query()
    ->whereHas('owner', fn ($q) => $q->where('id', $user->id))
    ->whereHas('loan', fn ($q) => $q->where('selected_lender_quote_algorithm', 'api-asset-nakatomi'))
    ->firstWhere('target', ApplicationTarget::lender())
);
$credentials->apiKey; // nakatomi-financial-customer
```

<a name="supported-lenders"></a>
### Supported lenders

- `App\Nodifi\Lenders\Credentials\NowFinance`
- `App\Nodifi\Lenders\Credentials\Plenti\Asset`
- `App\Nodifi\Lenders\Credentials\Plenti\Personal`
- `App\Nodifi\Lenders\Credentials\SocietyOne`
