# Lixi

- [Transaction types](#transaction-types)
    - [Supported transaction types](#transaction-types-supported)
- [Implementation](#implementation)
    - [Data Transfer Objects](#implementation-data-transfer-objects)
    - [Enums](#implementation-enums)
- [Lixi Transaction Service](#lixi-transaction-service)
    - [Valid Lixi package](#lixi-transaction-service-valid-package)
    - [Failed transactions](#lixi-transaction-service-failed-transactions)
- [Lixi Package transformation](#lixi-package-transformation)
    - [The Lixi Traveler](#lixi-package-transformation-traveler)
    - [Lixi actions](#lixi-package-transformation-actions)

[Lixi](https://lixi.org.au) is a member-based, not-for-profit organisation responsible for data standards that enable efficient transfer of financial data between organisation members.

<a name="transaction-types"></a>

## Transaction types

Lixi defines a set of standards for different transaction types. That is, exchange of financial data for different purposes.

The below table outlines each of the Lixi standards, those which are supported by the Nodifi platform, as well as the subset of supported versions.

For listed versions, the minimum denotes the minimum supported version, whilst the maximum denotes the maximum _tested_ version. Later versions than the tested maximum _may_ function, in accordance with the Lixi [deprecation strategy](https://lixi.org.au/lixi2-deprecation-strategy/).

<a name="transaction-types-supported"></a>

### Supported transaction types

| Transaction                                                                     | Purpose                                                                                                                                                      | Supported | Versions                                                                                                                                             |
| ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------ | --------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- |
| [ACC](https://lixi.org.au/lixi-standard/account-creation-acc/)                  | Enables messaging between lenders and loan servicing organisations or bank systems when creating a new loan account                                          | No        | &ndash;                                                                                                                                              |
| [CAL](https://lixi.org.au/lixi-standard/credit-applications-for-australia-cal/) | Standard for electronic lodgement of credit applications in Australia.                                                                                       | Yes       | >= [2.6.35](https://lixi.org.au/lixi-standard/lixi-cal-2_6_35-standard/)<br><= [2.6.74](https://lixi.org.au/lixi-standard/lixi-cal-2_6_74-standard/) |
| [CDA](https://lixi.org.au/lixi-standard/credit-decisioning-cda/)                | Standard for interfacing credit organisation systems with serviceability calculators.                                                                        | No        | &ndash;                                                                                                                                              |
| [CNZ](https://lixi.org.au/lixi-standard/credit-applications-for-nz-cnz/)        | Standard for electronic lodgement of credit applications in New Zealand.                                                                                     | No        | &ndash;                                                                                                                                              |
| [DAS](https://lixi.org.au/lixi-standard/document-preparation-das/)              | Standard for generating documentation necessary to originate a credit product or to engage with entities that take part in aspects of the settlement process | No        | &ndash;                                                                                                                                              |
| [LMI](https://lixi.org.au/lixi-standard/mortgage-insurance-lmi/)                | Standards for interfacing between lenders and insurers for submission, approval, and return of policy information for mortgage insurance applications        | No        | &ndash;                                                                                                                                              |
| [SVC](https://lixi.org.au/lixi-standard/serviceability-svc/)                    | Standard for interfacing credit origination systems with serviceability calculators.                                                                         | No        | &ndash;                                                                                                                                              |
| [VAL](https://lixi.org.au/lixi-standard/valuations-val/)                        | Standard for interfaces between lenders, valuers, and related service providers to order, execute, and return reports for real estate valuations.            | No        | &ndash;                                                                                                                                              |

<a name="implementation"></a>

## Implementation

Mapping of Lixi elements to Nodifi resources is managed through Data Transfer Objects and Enums.

Due to the sheer number of resources comprising a single standard, the relevant objects are generated using the [Enumerator](https://bitbucket.org/pgadevs/enumerator/src/main/) project. You may run this locally to generate the relevant resources and copy them across to Nodifi Data. Note that the generated documents will not take into consideration any customisations made to existing objects, so you must review changes when re-generating the DTO and Enum classes.

<a name="implementation-data-transfer-objects"></a>

### Data Transfer Objects

The generated Data Transfer Objects extend from the `App\Nodifi\Lixi\LixiDataTransferObject` object, which in turn extends from the `Spatie\DataTransferObject\FlexibleDataTransferObject`. The `FlexibleDataTransferObject` allows for unknown fields to be passed into the object, without raising an exception.

For known values, they must adhere to their corresponding standard definition. Packages that do not adhere to the relevant specification will raise a `App\Nodifi\Lixi\LixiDataTransferObjectError`.

This class is responsible for normalising Lixi properties, as well as basic implementations for convering Lixi objects into their Nodifi counterparts via the `toNodifi` method.

DTOs may define their own methods in aid of resolving `toNodifi`, though be vigilant when copying across newly generated classes which will not take these customisations into account.
<br><br>

#### `identifier(): ?string`

Not all Lixi resources have a unique identifier, however, for a consistent consumption experience, the `identifier` method is defined on the base class and will return `null`.

Child objects that do define a unique identifier may use the `UniquelyIdentified` trait, which will return the value of the `@UniqueID` field, as defined in the Lixi standard.

Should this need to change on a per-object basis, you may simply override this method.
<br><br>

#### `references(): array`

The `references` method will return an array of all object properties that reference another element somewhere within the Lixi package.
<br><br>

#### `toNodifi(): array`

The `toNodifi` method is responsible for mapping the Lixi object fields to their Nodifi counterparts.

This method must return an array of key-value pairs, where the key is the database field that its corresponding value will map to when creating FAM resource records.

When falling back to the base `toNodifi` method, the `LixiDataTransferObject` will recursively call `toNodifi` on all children, mapping DTOs and Enums to their corresponding values.

In doing so, each object is responsible for its own structure when Nodifi resources are created. This allows for better testability and narrower scopes of operation.

<a name="implementation-enums" />
### Enums

The generated Enum values extend from the `App\Nodifi\Lixi\Enum` object, which in turn extends from the `Spatie\Enum\Enum` object.

The generation of enums will also create child-class overrides for the following methods, where necessary.
<br><br>

#### `toNodifi(): ?string`

This allows fluent access to the corresponding Nodifi value for any given Enum value.

By default, this will return the enum's `value`, however, when a Enum needs to map to a different value within Nodifi, this may be overridden on a per-enum basis.

```php
<?php
// app/Nodifi/Lixi/Enum/Gender.php

public function toNodifi(): ?string
{
    return [
        'nonBinary' => 'Other',
        'undisclosed' => 'Other',
    ][$this->label] ?? $this->value;
}

App\Nodifi\Lixi\Enum\Gender::nonBinary()->toNodifi(); // Other
```

<br>

#### `element(): ?string`

Some resources, such as a `NonRealEstateAsset`, contain additional information about the resource in a child element based on an enum value.

The `element()` method is responsible for defining the target of the additional data.

For example, for a `NonRealEstateAssetType::motorVehicleAndTransport()` additional information about the asset can be found in the `motorVehicle` property of the `NonRealEstateAsset` resource.

This can be a simple string mapping, or use a lookup table.
<br><br>

#### `assetKind(): ?string`

Some enums, such as `VehicleType`, define a mapping between the enum value and a Nodifi asset kind resource.

This can be a simple string mapping, or use a lookup table.
<br><br>

#### `expenseKind(): ?string`

Some enums, such as `LivingExpenseCategory`, define a mapping between the enum value and a Nodifi expense kind resource.

This can be a simple string mapping, or use a lookup table.
<br><br>

#### `incomeKind(): ?string`

Some enums, such as `OtherIncomeType`, define a mapping between the enum value and a Nodifi income kind resource.

This can be a simple string mapping, or use a lookup table.
<br><br>

#### `liabilityKind(): ?string`

Some enums, such as `LiabilityType`, define a mapping between the enum value and a Nodifi liability kind resource.

This can be a simple string mapping, or use a lookup table.

<a name="lixi-transaction-service"></a>

## Lixi Transaction Service

The Lixi Transaction Service is the singular entry point for receiving and processing all Lixi Package payloads into the Nodifi platform.

The `LixiTransactionService` is responsible for two actions:

1. Ensuring we have received a valid Lixi Package (via the `LixiTransactionRequest` form request), and
2. Transforming the Lixi Package into a set of Nodifi resources bound to an `Application` resource

<a name="lixi-transaction-service-valid-package"></a>

### Valid Lixi Package

For our purposes, a Lixi Package is considered valid if:

- The `lixi` key is provided with a minimum of `Package.Content.Application` provided (even if if the `Application` element is empty)
- The `Package.SchemaVersion.@LIXITransactionType` is of a [supported type](#transaction-types-supported)
- The `Package.SchemaVersion.@LIXIVersion` is of a supported _minimum_ version
- If specified, the `loans.type` and `loans.product` values must be valid Loan Type and Loan Product enum values

In addition, for any children provided under the `Application` element, they will be validated in accordance with their corresponding [Data Transfer Objects](#implementation-data-transfer-objects). Failure to pass strict validation of known fields will result in a `LixiDataTransferObjectError` being raised, which is caught by the `LixiTransactionService`.

Failures to validate will result in a `422 Unprocessable Entity` error being returned to the API consumer, with relevant error messages provided for the consumer to resolve.

> {info}
> Note that validation takes into account only that valid data was received, and that it was of valid types, per the relevant [transaction](#transaction-types) definition. There is no logical validation carried out i.e. if the Package contains both `PersonApplicant` and `CompanyApplicant` data will not raise any exceptions.

<a name="lixi-transaction-service-failed-transactions"></a>

### Failed transactions

All failed requests are placed in storage as `lixi-request-{request-id}`, where `{request-id}` is derived from the `X-Request-ID` header.

The request payload is stored as an encrypted string and must be decrypted using Laravel's [encryption tools](https://laravel.com/docs/6.x/encryption#main-content), before being used. This is to provide protection for potentially sensitive data stored at rest.

Once decrypted, the request payload may be used for investigation and resolution of bugs, as necessary.

<a name="lixi-package-transformation"></a>

## Lixi Package transformation

Transformation of Lixi packages for [supported transaction types](#transaction-types-supported) is handled via the `TransformLixi` class.

The `toNodifi` method of the `TransformLixi` class uses the action pipeline paradigm to send a `LixiTraveler` object through a series of `LixiAction` classes responsible for creating, updating, and otherwise transforming the Lixi package into Nodifi resources.

By leveraging the action pipeline paradigm, we construct a complete application record in discrete steps. This affords us the ability to perform discrete operations on and with the Lixi package, providing great flexibility as well as granular testability of individual actions.

Each action class, which extends from the `LixiAction` abstract is responsible for one specific action. This starts with creating the application record, but also associating people resources, assets, income, expenses, and more.

Separating the transformation of a Lixi package from the service/controller layer of our API allows us to create Artisan commands to reprocess payloads that may have [failed to process](#lixi-transaction-service-failed-transactions), once any issues have been identified and resolved.

<a name="lixi-package-transformation-traveler"></a>

### The Lixi Traveler

The `LixiTraveler` is a Plain Old PHP Object (POPO) that encapsulates behaviour specific to a Lixi package that is traveling through various actions of the action pipeline.

It allows for each individual action to get or set its own FAM resources, interact with the ovararching `Application` model, and reach other resources via references to unique identifiers.

When creating setter methods, the method should return `self` in order to provide a fluent interface.

When creating getter methods, these should return individual values, or arrays of values that have been previously set on the `LixiTraveler` instance.

```php
LixiTraveler::make()
    ->setLixiPackage(Request::input('lixi'))
    ->setUser(Request::user());
```

<br>

<a name="lixi-package-transformation-traveler-setApplication"></a>

#### `setApplication(Application $application): self`

Sets the `App\Models\Application\Application` model on the instance, such that subsequent `LixiAction` classes can reference and associate related FAM resources to the application.
<br><br>

<a name="lixi-package-transformation-traveler-setLixiPackage"></a>

#### `setLixiPackage(LixiPackage $package): self`

Sets the `LixiPackage` on the instance, such that subsequent `LixiAction` classes can reference data from the payload.
<br><br>

<a name="lixi-package-transformation-traveler-setFamResource"></a>

#### `setFamResource(string $lixiId, int $famId): self`

When creating FAM resources from Lixi Package elements, this method will store a reference to the FAM resource alongside the unique ID for the record in the Lixi Package.

This allows later actions to easily reference resources that were previously created without having to re-query the database for them.

For example, addresses that were associated with the application by `AssociateResources` can later be referenced the `X_ResidentialAddress` property of a `PersonApplicant.Contact.CurrentAddress` element when the `AssociateCurrentOccupancies` action is run.
<br><br>

<a name="lixi-package-transformation-traveler-setUser"></a>

#### `setFamResource(User $user): self`

Sets the `App\User` model on the `LixiTraveler` resource, for any actions that need to work with a user relevant to the package payload.
<br><br>

<a name="lixi-package-transformation-traveler-getApplication"></a>

#### `getApplication(): Application`

Once [set](#lixi-package-transformation-traveler-setApplication) on the `LixiTraveler`, this method will return the `Application` model, which can be used by subsequent actions to relate resources directly to the application.
<br><br>

<a name="lixi-package-transformation-traveler-getFamResource"></a>

#### `getFamResource(?string $key): ?string`

Once [set](#lixi-package-transformation-traveler-setFamResource) on the `LixiTraveler`, this method will return the integer identifier for the corresponding FAM resource.

In some scenarios, it is sufficient use the integer `id` value when associating related resources.

```php
$traveler
    ->getApplication()
    ->occupancies()
    ->associate(
        $traveler->getFamResource($applicant->contact->currentAddress->X_ResidentialAddress)
    );
```

The integer identifiers may also be used for making slim models, when models resources are required for relating resources.

```php
Asset::make()->forceFill([
    'id' => $traveler->getFamResource($asset->uniqueID),
])->incomes()->attach($income);
```

<br><br>

<a name="lixi-package-transformation-traveler-getPackage"></a>

#### `getPackage(): LixiPackage`

Once [set](#lixi-package-transformation-traveler-setLixiPackage) on the `LixiTraveler`, this method will return the `LixiPackage` object.
<br><br>

<a name="lixi-package-transformation-traveler-getUser"></a>

#### `getUser(): User`

Once [set](#lixi-package-transformation-traveler-setUser) on the `LixiTraveler`, this method will return the `App\User` model, which can be used by subsequent actions to relate resources to the user that made the transform request.
<br><br>

<a name="lixi-package-transformation-traveler-hasFamResource"></a>

#### `hasFamResource(?string $key): bool`

Determines whether or not a FAM resource has been created for the given `$key` value, which typically represents a Lixi element's unique identifier.

<a name="lixi-package-transformation-actions"></a>

### Lixi actions

Lixi actions are discrete PHP classes responsible for one part of the Lixi package [transformation pipeline](#lixi-package-transformation).

Each action class must extend from the `App\Nodifi\Lixi\Actions\Action` class and define an `execute(): void` method.

Within the `execute` method, the class should carry out its main purpose. This may be to create an application record, associate FAM resources, or run services against the Lixi package.

The parent `LixiAction` class is responsible for construction and execution of each task via the `__invoke` method.

In addition, the `LixiAction` class will act as a proxy directly through to the `LixiTraveler` instance. This means that you can reference methods on the `$traveler` instance property either explicitly via `$this->traveler` or implicitly via `$this`.

```php
$application = $this->traveler->getApplication();

// Is the same as
$application = $this->getApplication();
```

Whilst an action class _may_ create additional methods - as in `AssociatePersonApplicantIncome` - it is important to keep each action singularly focussed.

In doing so, each class becomes discretely testable and less tightly coupled to the order in which it is executed.

> {info}
> **Action ordering**
>
> Whilst it is a goal that action classes can be executed for any given traveler, and in any order, there are scenarios where certain actions must be be carried out after others are complete. For example, associating occupancies can only occur after addresses and applicants have been created.
> <br><br>
> With that in mind, actions should be responsible from ensuring their dependencies are met before completing operations, which will minimise cascading failure when optional fields are missing.
