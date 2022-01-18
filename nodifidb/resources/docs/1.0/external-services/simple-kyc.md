# Simple KYC

- [Vendor documentation](#vendor-documentation)
- [Client SDK](#client-sdk)
- [Authentication](#authentication)
    - [Refreshing tokens](#refreshing-tokens)
- [Available methods](#available-methods)

Simple KYC (SKYC) is a data provider that aggregates multiple sources to allow simplified and consolidated client onboarding.

- [SKYC Website](https://www.simplekyc.com/)
- [SKYC Developer portal](https://developer.simplekyc.com/landing)
- [API integration development](https://app.clickup.com/t/1ufxbfp)

## Vendor documentation

Documentation for the API is provided, though is incomplete and in some places incorrect. To minimise disruption of working with the data, a client SDK has been developed in order to allow rapid development of the integration with the Nodifi platform.

This handles the request/response lifecycle with the SKYC and returns all the available information in structured Data Transfer Objects (DTOs).

## Client SDK

The client SDK is bound to Laravel's service container as a singleton and may be resolved when interactions with the API are required.

```php
use App\Nodifi\SimpleKyc\Contracts\Client;
use Illuminate\Support\Facades\App;

$client = App::make(Client::class);
```

## Authentication

Authentication to the SKYC API is handled in two parts:

1. A `Ocp-Apim-Subscription-Key` header
r. A short-lived token passed using the `Authorization: Bearer <token>` header

As the token is short-lived (12 hours), the token itself is stored in a cache key denoted by `SimpleKycClient::TOKEN_CACHE_KEY`.

It is not necessary to login or directly reference this key, but the life cycle is as follows:

Whenever the client is resolved from the container, it will initialise itself and perform a login process to establish a valid token. This token is then cached for a period of 11 hours, to avoid situations where an overlap in times leaves us with an invalid token.

In the event that a valid token does not exist in the cache and cannot be retrieved from the SKYC API, a `SimpleKycClientException` will be thrown.

### Refreshing tokens

Should a request be made to the SKYC API that returns an unauthorised response, the `SimpleKycClient` will attempt to refresh the token one time, then retry the request.

If this process fails, a `SimpleKycClientException` will be thrown.

## Available methods

### `createApplication`

### `getApplications`

### `getApplication`

### `getApplicationData`

### `getAllApplicationReports`

### `getApplicationReport`

### `getApplicationStatus`

### `getApplicationTreeServices`

### `getApplicationTreeServices`

### `updateApplication`

Not currently implemented
