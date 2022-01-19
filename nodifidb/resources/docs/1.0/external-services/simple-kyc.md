# Simple KYC

- [Vendor documentation](#vendor-documentation)
- [Client SDK](#client-sdk)
    - [Configuration](#client-configuration)
- [Authentication](#authentication)
    - [Refreshing tokens](#refreshing-tokens)
- [Application resource](#application-resource)
- [Client methods](#client-methods)
    - [createApplication](#method-createApplication)
    - [getApplications](#method-getApplications)
    - [getApplicationStatus](#method-getApplicationStatus)
    - [getApplication](#method-getApplication)
    - [getApplicationData](#method-getApplicationData)
    - [getApplicationReports](#method-getApplicationReports)
    - [getApplicationReport](#method-getApplicationReport)
    - [getApplicationTreeServices](#method-getApplicationTreeServices)
    - [getApplicationTreeService](#method-getApplicationTreeService)
    - [updateApplication](#method-updateApplication)
- [Supporting methods](#supporting-methods)
- [Faking requests](#faking-requests)
- [Sample data](#sample-data)
- [Sample responses](#sample-responses)

Simple KYC (SKYC) is a data provider that aggregates multiple sources to allow simplified and consolidated client onboarding.

- [SKYC Website](https://www.simplekyc.com/)
- [SKYC Developer portal](https://developer.simplekyc.com/landing)
- [API integration development](https://app.clickup.com/t/1ufxbfp)

<a name="vendor-documentation" />
## Vendor documentation

Documentation for the API is provided, though is incomplete and in some places incorrect. To minimise disruption of working with the data, a client SDK has been developed in order to allow rapid development of the integration with the Nodifi platform.<br><br>

This handles the request/response lifecycle with the SKYC and returns all the available information in structured Data Transfer Objects (DTOs).

<a name="client-sdk" />
## Client SDK

The client SDK is bound to Laravel's service container as a singleton and may be resolved when interactions with the API are required.

```php
use App\Nodifi\SimpleKyc\Contracts\Client;
use Illuminate\Support\Facades\App;

$client = App::make(Client::class);
```

<a name="client-configuration" />
### Configuration

Configuration of the API client is via variables defined in the `.env` file.

```ini
# SimpleKYC credentials
SIMPLEKYC_OCP_APIM_SUBSCRIPTION_KEY=
SIMPLEKYC_API_BASE_URL=https://sandbox-aus-api.simplekyc.com
SIMPLEKYC_API_USERNAME=
SIMPLEKYC_API_PASSWORD=
```

<a name="authentication" />
## Authentication

Authentication to the SKYC API is handled in two parts:

1. An `Ocp-Apim-Subscription-Key` header
1. A short-lived token passed using the `Authorization: Bearer <token>` header

As the token is short-lived (12 hours), the token itself is stored in a cache key denoted by `SimpleKycClient::TOKEN_CACHE_KEY`.<br><br>

It is not necessary to login or directly reference this key, but the life cycle is as follows:<br><br>

Whenever the client is resolved from the container, it will initialise itself and perform a login process to establish a valid token. This token is then cached for a period of 11 hours, to avoid situations where an overlap in times leaves us with an invalid token.<br><br>

In the event that a valid token does not exist in the cache and cannot be retrieved from the SKYC API, a `SimpleKycClientException` will be thrown.

<a name="refreshing-tokens" />
### Refreshing tokens

Should a request be made to the SKYC API that returns an unauthorised response, the `SimpleKycClient` will attempt to refresh the token one time, then retry the request.<br><br>

If this process fails, a `SimpleKycClientException` will be thrown.

<a name="application-resource" />
## Application resource

The `App\Nodifi\SimpleKyc\Resources\Application` DTO is used to encapsulate the unique application ID when making requests to the SKYC API, as well as creating new application requests.

This is the only resource you will typically need to initialise yourself, via a number of different methods.

<a name="class-constructor" />
### Class constructor

If you need specific control over the parameters being passed to the DTO, you may use normal class constructor behaviour, passing a key/value array as the only argument.

```php
use App\Nodifi\SimpleKyc\Resources\Application;

$application = new Application([
    'applicationId' => '1111-2222-3333-4444',
    'referenceId' => 'PositiveLendingSolutions-Nodifi-a1b2c3d4',
    'abn' => '12345678901',
    'acn' => '123456789',
]);
```

When a key is omitted from the constructor parameters, it will be stripped and a default value of `null` assigned.

<a name="named-constructors" />
### Named constructors

The `Application` resource includes a number of named constructors to shortcut instantiation of the object for specific use cases.

* `forId` - when instantiating a resource to lookup an existing application in the SKYC API
* `forBusiness` - when instantiating a resource for an ABN.
* `forCompany` - when instantiating a resource for an ACN

<a name="client-methods" />
## Client methods

<a name="method-createApplication" />
### `createApplication`

Create a new application within the SKYC platform. You must provide _either_ the `abn` or `acn` parameter, or use one of either the `forBusiness` or `forCompany` static constructors.<br>

```php
// Signature
createApplication(Application $application): Application

// Example
$application = $client->createApplication(
    Application::forBusiness('12142682513')
);

if ($application->applicationId) {
    // Application was successfully created
}
```
<br>

A `referenceId` value is required, however, a unique string of the format `PositiveLendingSolutions-Nodifi-<unique_id>` will be generated if none is specified.<br><br>

An `Application` resource will be returned n successful creation, which will have the `applicationId` parameter set. This value should be used for subsequent operations on that application.

<a name="method-getApplications" />
### `getApplications`

Find all applications that were created between the given dates. When the `$createdTo` argument is omitted, the `$createdFrom` value will be used.

```php
// Signature
getApplications(
    DateTime $createdFrom, 
    ?DateTime $createdTo = null
): GetApplicationsResponse

// Example
$response = $client->getApplications(now());

if ($response->response) {
    /** @var \App\Nodifi\SimpleKyc\Resources\Application[] */
    $response->applications
}
```

<a name="method-getApplicationStatus" />
### `getApplicationStatus`

As SKYC aggregates data from multiple third party sources, additional information will not be immediately available for extra processing.<br>

```php
// Signature
getApplicationStatus(Application $application): GetApplicationStatusResponse

// Example
$response = $client->getApplicationStatus(
    Application::forId('8200-2396-7882-4078')
);

if ($response->overallComplete()) {
    /** @var \App\Nodifi\SimpleKyc\Resources\OperationalStatus[] */
    $response->operationalStatus
}
```
<br>

Sending a request with `getApplicationStatus` allows you to check on the lookup status before proceeding with additional processing.<br><br>

You can check the application completion status using the `applicationComplete` method, as well as checking the overall completion status using the `overallComplete` method on the `GetApplicationStatusResponse` object.

<larecipe-card type="info">
    In future, we anticipate having the ability to provide SKYC with a callback URL, and they will send an update when the application processing is complete.
</larecipe-card>

<a name="method-getApplication" />
### `getApplication`

Fetch the data for a specific application created from a `createApplication` request.

```php
// Signature
getApplication(Application $application): GetApplicationResponse

// Example
$response = $client->getApplication(
    Application::forId('3929-1272-4948-3539');
);

if ($response->response === true) {
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Data */
    $response->data
}
```

<a name="method-getApplicationData" />
### `getApplicationData`

Similarly to [`getApplication`](#method-getApplication), fetch the data for a specific `applicationId` from a `createApplication` request.<br><br>

This method provides a much more comprehensive data output than that provided by `getApplication`.

```php
// Signature
getApplicationData(Application $application): GetApplicationDataResponse

// Example
$response = App::make(Client::class)
    ->getApplicationData(
        Application::forId('3929-1272-4948-3539')
    );

if ($response->response === true) {
    /** @var \App\Nodifi\Simple\Resources\Response\GetApplicationData\Data */
    $response->data
}
```

<a name="method-getApplicationReports" />
### `getApplicationReports`

Fetch all reports available for the given application.

```php
// Signature
getApplicationReports(Application $application): GetAllApplicationReportsResponse

// Example
$response = App::make(Client::class)
    ->getApplicationReports(
        Application::forId('8200-2396-7882-4078')
    );

if ($response->response === true) {
    /** @var \App\Nodifi\SimpleKyc\Resources\Report[] */
    $response->reports
}
```
<br>

The `Report` resource provides the report `name`, `hash` (for use with the [`getApplicationReport`](#method-getApplicationReport) method), `documentType`, and `url`.<br><br>

Note that the `url` value is a <em>signed URL</em> and will expire so should be considered invalid if not used immediately.

<a name="method-getApplicationReport" />
### `getApplicationReport`

Fetch a specific report for the given application.<br><br>

The `$hash` parameter is obtained from running [`getApplicationReports`](#method-getApplicationReports).<br><br>

The `$type` parameter will default to `ApplicationReportType::url()` when not specified.

```php
// Signature
getApplicationReport(
    Application $application,
    string $hash,
    ?ApplicationReportType $type = null
): GetApplicationReportResponse

// Example
$response = $client->getApplicationReport(
    $application = Application::forId('3929-1272-4948-3539'),
    '10293c121e7d627da34c8f4fac82cd9570d6cfc0'
);

if ($response->response === true) {
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReport\Data */
    @response->data
}
```

<a name="method-getApplicationTreeServices" />
### `getApplicationTreeServices`

List all of the services associated with the given application.<br><br>

The values from the response's `$services` property can be used for a subsequent [`getApplicationTreeService`](#method-getApplicationTreeService) request.

```php
// Signature
getApplicationTreeServices(Application $application): GetApplicationTreeServicesResponse

// Example
$response = $client->getApplicationTreeServices(
    Application::forId('3285-4024-4257-4958')
);

if ($response->response) {
    /** @var string[] */
    $response->services
}
```

<a name="method-getApplicationTreeService" />
### `getApplicationTreeService`

Fetch the data tree for a specific service returned from a [`getApplicationTreeServices`](#method-getApplicationTreeServices) request.

```php
// Signature
getApplicationTreeService(Application $application, string $service): GetApplicationTreeServiceResponse

// Example
$response = $client->getApplicationTreeService(
    Application::forId('3285-4024-4257-4958'),
    'ubos'
);

if ($response->response === true) {
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeService\Data */
    $response->data
}
```

<a name="method-updateApplication" />
### `updateApplication`

<larecipe-card type="info">
    This method is not currently used or implemented.
</larecipe-card>

```php
// Signature
updateApplication(Application $application);
```

<a name="supporting-methods">
## Supporting methods

<a name="supporting-method-response" />
### `response`

Return the full response object from the previous request.

```php
// Signature
response(): ?ZttpResponse
```

<a name="supporting-method-json" />
### `json`

Return the JSON payload from the previous request.

```php
// Signature
json(): array
```

<a name="supporting-method-errors" />
### `errors`

When a `ValidationException` was thrown, this method will return a `MessageBag` instance for the erroneous data.

```php
// Signature
errors(): MessageBag
```

<a name="supporting-method-status" />
### `status`

Return the HTTP status code from the previous request.

```php
// Signature
status(): int
```

<a name="supporting-method-isOk" />
### `isOk`

Determine if the previous request was successful.

```php
// Signature
isOk(): bool
```

<a name="supporting-method-notFound" />
### `notFound`

Determine if the previous request resulted in a not found error.

```php
// Signature
notFound(): bool
```

<a name="supporting-method-hasClientError" />
### `hasClientError`

Determine if the previous request resulted in a client error.

```php
// Signature
hasClientError(): bool
```

<a name="supporting-method-snapshot" />
### `snapshot`

Store a snapshot of the last completed request as fixture data for further analysis or testing.

<larecipe-card type="info">
    This method is only available as part of the `SimpleKycClient` and will only record JSON data in the `local` application environment.
</larecipe-card>

```php
// Signature
snapshot(): self

// Example
$response = $client->getApplication(
    Application::forId('8200-2396-7882-4078')
);

// Saves to tests/fixtures/simplekyc-api-<callee>-<YmdHis>.json
$client->snapshot();
```

<a name="faking-requests" />
## Faking requests

A fake implementation of the `App\Nodifi\SimpleKyc\Contracts\Client` contract is provided as `App\Nodifi\SimpleKyc\FakeSimpleKycClient`.<br><br>

This client can be used to mock responses without hitting the SKYC API directly, providing a quicker feedback loop.<br><br>

See `tests/Unit/SimpleKyc` for examples of the fake client's usage.<br><br>

To use the fake client, first, bind the implementation to the container:

```php
App::singleton(Client::class, FakeSimpleKycClient::class);
```

Now when resolving the `Client` from the container, a fake will be returned that always uses fixture data taken from `tests/fixtures`.<br><br>

```php
$client->getApplication(Application::forId('anything-will-do'));

// Returns a `GetApplicationDataResponse` for `tests/fixtures/simplekyc-api-response-getApplicationData.json`
```
<br>
If you have taken a [`snapshot`](#supporting-method-snapshot) of a response that you would like to pass through the corresponding fake client, you may do so with the `overrideResponse` method, passing it the fixture name (without `.json` extension).

```php
$client
    ->overrideResponse('simplekyc-api-response-getApplicationData-interesting-response')
    ->getApplicationData();

// Returns a `GetApplicationDataResponse` for `tests/fixtures/simplekyc-api-response-getApplicationData-interesting-response.json`
```

<larecipe-card type="info">
    Note that the JSON data must be in a format compatible with the relevant response object you are calling<br><br>
    That is, you should not pass a <code>getApplicationData</code> snapshot to the <code>getApplicationStatus</code> method.
</larecipe-card>

<a name="sample-data" />
## Sample data

During development, and using the sandbox API, you will only be able to create applications and fetch data for companies in SKYC's [test data](https://developer.simplekyc.com/documentation/kyc-onboard/test-data) list.<br><br>

The entities in the test data list are cached, so no ASIC lookup fee is associated with these calls.<br><br>

These entities are used for all integration testing in order to provide "real" data, without incurring charges.<br><br>

You may also lookup non-incorporated entities with the ABR as there are no costs incurred for this.

<a name="sample-responses" />
## Sample responses

Sample responses for each of the [client methods](#available-methods) are included in the `tests/fixtures` folder of the repository as `*.json` files.<br><br>

These sample responses are saved in the format of `simplekyc-api-response-<method>.json` and map to the corresponding client method name.<br><br>

In some scenarious, such as with `getApplication` and `getApplicationData`, there are results sets for specific entities i.e. `simplekyc-api-response-getApplication-credit-data-solutions.json` and `simplekyc-api-response-getApplicationData-illion-nominees.json`.<br><br>

These entity-specific responses allow you to better understand the data structures for different entity types i.e. trust, partnership, etc.<br><br>

With relevant editor integrations (such as VSCode's [Intelephense](https://marketplace.visualstudio.com/items?itemName=bmewburn.vscode-intelephense-client) plugin), you will be able to get automatic completion of the response objects directly.
