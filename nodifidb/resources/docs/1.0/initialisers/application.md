# Application Initialisers

The process of initialising an application involves creating not only the `Application` model, but also several associated FAMs.

Given the number of resources that need to exist to establish a baseline, initialisers greatly streamline the process.

## Architecture

Initialisers extend from the parent `App\Nodifi\Initialisers\ApplicationInitialiser` class, and should be named after the corresponding application template.

i.e. to initialise an application for a `Consumer - Individual` application, you would create a `ConsumerIndividual` initialiser child class.

The initialiser will automatically resolve the template and create an application based on it, as well as running the calculate service for the application.

### `template(): string`

By default, an initialiser will use the class base name as the corresponding template from which to scaffold the service.

That is to say that the `App\Nodifi\Initialisers\ConsumerIndividual` initialiser will scaffold a new application using the `ConsumerIndividual` template.

In scenarios where the class name does not match the template value, you may simply override the `template(): string` method with the custom logic.

This is useful when you wish to establish sub-classes of application initialisers for specific application subsets.

Note that the returned template value _must_ match a corresponding `App\Http\Templates` file.

## Initialise a new application

There are two methods for instantiating a new `ApplicationInitialiser` class - the traditional constructor method and the fluent `make` method.

```php
$application = Application::firstWhere('guid', $request->input('guid'));

// Traditional
$initialiser = new ConsumerIndividual($application)
$initialiser
    ->withApplicant(/* .. */)
    ->withLoan(/* .. */)
    ->withAssisterSub(/* .. */)
    ->withCurrentOccupancy(/* .. */)
    ->handle(/* .. */);

// Fluent constructor
ConsumerIndividual::make($application)
    ->withApplicant(/* .. */)
    ->withLoan(/* .. */)
    ->withAssisterSub(/* .. */)
    ->withCurrentOccupancy(/* .. */)
    ->handle();
```

## Available initialisation customisations

### `withApplicant(array $attributes = []): self`

You may pass a key/value array of `$attributes` to the `withApplicant` method, that maps data to the application's primary `people` resource.

### `withCurrentOccupancy(array $attributes = []): self`

You may pass a key/value array of `$attributes` to the `withCurrentOccupancy` method.

This will create an `addresses` resource, the current `occupancies` resource, and link it with the primary `people` resource.

### `withLoan(array $attributes = []): self`

You may pass a key/value array of `$attributes` to the `withLoan` method, that maps data to the application's `loans` resource.

### `withAssisterSub(array $attributes = []): self`

You may pass a key/value array of `$attributes` to the `withAssisterSub` method, that maps data to the application's `assister-submissions` resource.

## Initialisation lifecycle

### `initialise(): void`

The `initialise()` method is responsible for running the defined template against the given application.

### `beforeCreated(): void`

For any initialisation that needs to take place before the `App\Events\Application\Created` event is fired.

By default, this will update the `loan` and primary `people` applicant resources.

### `afterCreated(): void`

For any initialisation that needs to take place after the `App\Events\Application\Created` event is fired.

By default, this will update the `sub` resource, and create the current `occupancies` resource and related resources, when `withCurrentOccupancy()` is specified.

### `calculate(): void`

Runs the `App\Nodifi\Services\CalculateService` service over the given application.
