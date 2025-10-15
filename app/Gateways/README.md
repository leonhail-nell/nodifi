# Salesforce Mock Gateway

A dynamic mock system for Salesforce API requests that allows predictable testing and local development without making real API calls.

## Overview

The Mock Gateway uses Saloon's global middleware system to intercept Salesforce API requests and return predictable responses based on input patterns (similar to Stripe's test card system).

## Configuration

Add these environment variables to enable the mock gateway:

```bash
# Enable the mock gateway (typically only in local/testing environments)
SF_MOCK_GATEWAY_ENABLED=true

# Optional: Log intercepted requests for debugging
SF_MOCK_GATEWAY_LOG_REQUESTS=false

# Optional: Fail on unrecognized patterns vs allowing requests to continue
SF_MOCK_GATEWAY_STRICT_MODE=false
```

## Usage Patterns

The mock gateway responds to specific input patterns to return predictable outputs:

### Authentication

```php
// Success: Returns valid access token
$api->login('test@success.com', 'password', 'client_id', 'client_secret');

// Expired credentials: Returns 400 error
$api->login('test@expired.com', 'password', 'client_id', 'client_secret');

// Invalid credentials: Returns 400 error
$api->login('test@invalid.com', 'password', 'client_id', 'client_secret');
```

### Contact Queries

```php
// Returns multiple contacts (3 results)
$api->executeQueryRaw("SELECT Id, FirstName FROM Contact WHERE FirstName LIKE '%Michael%'");

// Returns single contact
$api->executeQueryRaw("SELECT Id, FirstName FROM Contact WHERE Email LIKE '%Michael Dyrynda%'");

// Returns empty results
$api->executeQueryRaw("SELECT Id, FirstName FROM Contact WHERE Email LIKE '%NonExistent%'");

// Returns 500 error
$api->executeQueryRaw("SELECT Id, FirstName FROM Contact WHERE Email LIKE '%Error500%'");
```

### Account Queries

```php
// Returns multiple accounts
$api->executeQueryRaw("SELECT Id, Name FROM Account WHERE Name LIKE '%MultipleAccounts%'");

// Returns empty results
$api->executeQueryRaw("SELECT Id, Name FROM Account WHERE Name LIKE '%NonExistent%'");
```

## Architecture

The system consists of:

- `MockGatewayServiceProvider`: Registers global middleware when enabled
- `SalesforceMockHandler`: Identifies and handles Salesforce requests
- `SalesforcePatterns`: Pattern matching logic for different scenarios
- `SalesforceResponseBuilder`: Constructs realistic mock responses

## Extending for Other Services

To add mock support for other Saloon-based integrations:

1. Create a handler class implementing `MockHandlerInterface`
2. Add pattern matching logic specific to your service
3. Create response builders for your service's response format
4. Register the handler in the configuration

Example structure:

```
app/Gateways/Box/Fake/
  BoxMockHandler.php
  BoxPatterns.php
  BoxResponseBuilder.php
```

## Testing

The mock gateway includes comprehensive tests demonstrating:

- Pattern matching for different scenarios
- Response format validation
- Integration with existing Salesforce actions
- Service provider registration

Run tests with: `./vendor/bin/pest tests/Feature/Gateways/`
