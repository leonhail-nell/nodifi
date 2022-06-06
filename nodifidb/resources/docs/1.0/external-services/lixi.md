# Lixi

- [Transaction types](#transaction-types)
- [Implementation](#implementation)
    - [Data Transfer Objects](#implementation-data-transfer-objects)
    - [Enums](#implementation-enums)

[Lixi](https://lixi.or.au) is a member-based, not-for-profit organisation responsible for data standards that enable efficient transfer of financial data between organisation members.

<a name="transaction-types" />
## Transaction types

Lixi defines a set of standards for different transaction types. That is, exchange of financial data for different purposes.

The below table outlines each of the Lixi standards, those which are supported by the Nodifi platform, as well as the subset of supported versions. 

For listed versions, the minimum denotes the minimum supported version, whilst the maximum denotes the maximum _tested_ version. Later versions than the tested maximum _may_ function, in accordance with the Lixi [deprecation strategy](https://lixi.org.au/lixi2-deprecation-strategy/).

| Transaction | Purpose | Supported | Versions |
| ----------- | ------- | --------- | -------- |
| [ACC](https://lixi.org.au/lixi-standard/account-creation-acc/) | Enables messaging between lenders and loan servicing organisations or bank systems when creating a new loan account | No | &ndash; |
| [CAL](https://lixi.org.au/lixi-standard/credit-applications-for-australia-cal/) | Standard for electronic lodgement of credit applications in Australia. | Yes | >= [2.6.35](https://lixi.org.au/lixi-standard/lixi-cal-2_6_35-standard/), <= [2.6.49](https://lixi.org.au/lixi-standard/lixi-cal-2_6_49-standard/) |
| [CDA](https://lixi.org.au/lixi-standard/credit-decisioning-cda/) | Standard for interfacing credit organisation systems with serviceability calculators. | No | &ndash; |
| [CNZ](https://lixi.org.au/lixi-standard/credit-applications-for-nz-cnz/) | Standard for electronic lodgement of credit applications in New Zealand. | No | &ndash; |
| [DAS](https://lixi.org.au/lixi-standard/document-preparation-das/) | Standard for generating documentation necessary to originate a credit product or to engage with entities that take part in aspects of the settlement process | No | &ndash; |
| [LMI](https://lixi.org.au/lixi-standard/mortgage-insurance-lmi/) | Standards for interfacing between lenders and insurers for submission, approval, and return of policy information for mortgage insurance applications | No | &ndash; |
| [SVC](https://lixi.org.au/lixi-standard/serviceability-svc/) | Standard for interfacing credit origination systems with serviceability calculators. | No | &ndash; |
| [VAL](https://lixi.org.au/lixi-standard/valuations-val/) | Standard for interfaces between lenders, valuers, and related service providers to order, execute, and return reports for real estate valuations. | No | &ndash; |

<a name="implementation" />
## Implementation

Mapping of Lixi elements to Nodifi resources is managed through Data Transfer Objects and Enums.

Due to the sheer number of resources comprising a single standard, the relevant objects are generated using the [Enumerator](https://bitbucket.org/pgadevs/enumerator/src/main/) project. You may run this locally to generate the relevant resources and copy them across to Nodifi Data. Note that the generated documents will not take into consideration any customisations made to existing objects, so you must review changes when re-generating the DTO and Enum classes.

<a name="implementation-data-transfer-objects" />
### Data Transfer Objects

The generated Data Transfer Objects extend from the `App\Nodifi\Lixi\LixiDataTransfer` object, which in turn extends from the `Spatie\DataTransferObject\FlexibleDataTransferObject`. The `FlexibleDataTransferObject` allows for unknown fields to be passed into the object, without raising an exception.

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

<a name="implementation-enums" />
### Enums

The generated Enum values extend from the `App\Nodifi\Lixi\Enum` object, which in turn extends from the `Spatie\Enum\Enum` object.

#### `toNodifi(): ?string`

#### `element(): ?string`

#### `assetKind(): ?string`

#### `expenseKind(): ?string`

#### `incomeKind(): ?string`

#### `liabilityKind(): ?string`
