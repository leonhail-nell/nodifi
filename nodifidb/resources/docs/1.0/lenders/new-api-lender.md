# Adding New API Lender

<!-- Table of Contents - right sidebar -->
  - [API Lenders](#nod-lenders)
  - [Mapping](#step-1)
  - [Services Config and Env](#step-2) 
  - [Create Classes, Trait, Enum and Config](#step-3)
  - [Payload](#step-4)
  - [Config Cache](#step-5)

<a name="nod-lenders"></a>

## API Lenders

API Lenders are the lenders that are using its own API

<a name="step-1"></a>

### Step 1 - Mapping

Map the lender API request payload fields to the this **[sheet](https://docs.google.com/spreadsheets/d/11OZx9uWwTWzRgnGHHh7SgfgCnrOCvh-cEjfFjZf6TWg/edit#gid=1703111321)** 

> {info}
> You may contact the Lender API Developers to seek some assistance regarding their fields, terms and validations.

<a name="step-2"></a>
### Step 2 - Services Config and Env

Set the `.env` file and services config located in `config\services.php`.

> {warning}
> You will get the below information to the Lender API Docs given by the Lender API Developers.

Update these files and it should look like this:

```env
# New Lender Integration API
NEWLENDER_MODE=development
NEWLENDER_URL={insert lender api link}
NEWLENDER_TOKEN_KEY={random string here}
```

```php
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */
    
    ...

    /*
     *
     * Lenders
     *
     */

   'new-lender' => [
        'mode' => env('NEWLENDER_MODE', 'development'),
        'url' => env('NEWLENDER_URL'),
        'token-key' => env('NEWLENDER_TOKEN_KEY'),
    ],
];
```

---

<a name="step-3"></a>

### Step 3 - Create Classes, Trait, Enum and Config

Start building classes, trait, enum mapping and config for the integration using the command below.

```bash
php artisan add:lender --name="New Lender" --type=personal
```

> {info}
> **NOTE:** add:lender {--name= : Lender name} {--type= : Loan type}.

---

This will generate files like these:

1. `App\Nodifi\Lenders\NewLender\RunQuote.php`

```php
<?php

namespace App\Nodifi\Lenders\NewLender;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Traits\NewLender;

class RunQuote extends BaseApi
{
    use NewLender;
    
    private $endpoint = "put-lender-endpoint-here";
    
    protected function runLender()
    {
        $application = $this->data();
        
        $this->setDefaultQuoteResponse();
        $this->setPayload();
        $this->setRequest();
    }
    
    /**
     * This method sets the request payload and also the enum mapping will happen inside this method.
     *
     */
    protected function setPayload()
    {
        $this->payload = [];
    }
    
    /**
     * This method sets the headers and encoding the payload into json
     *
     */
    protected function setRequest()
    {
        $this->request = [
            'headers' => [
               'Content-Type' => 'application/json',
               'Accept' => 'application/json',
             ],
             'payload' => [
                'body' => json_encode($this->payload),
             ]
       ];
    }
}
```

2. `App\Nodifi\Lenders\NewLender\SubmitApplication.php`

```php
<?php

namespace App\Nodifi\Lenders\NewLender;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Traits\NewLender;

class SubmitApplication extends BaseApi
{
    use NewLender;
    
    private $endpoint = "put-lender-endpoint-here";
    
    protected function runLender()
    {
        $application = $this->data();
        
        $this->setPayload();
        $this->setRequest();
    }
    
    /**
     * This method sets the request payload and also the enum mapping will happen inside this method.
     *
     */
    protected function setPayload()
    {
        $this->payload = [];
    }
    
    /**
     * This method sets the headers and encoding the payload into json
     *
     */
    protected function setRequest()
    {
        $this->request = [
            'headers' => [
               'Content-Type' => 'application/json',
               'Accept' => 'application/json',
             ],
             'payload' => [
                'body' => json_encode($this->payload),
             ]
       ];
    }
}
```

3. `App\Nodifi\Lenders\Traits\NewLender.php`

```php
<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\LenderHelpers;

trait NewLender
{
    // insert your methods here
}

```

This trait file will have all the methods/calculations that are helpful to all the process of the generated Lender. Update this trait file to look like something like this:

```php
<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\LenderHelpers;

trait NewLender
{
    public function getCurrentOccupancy($occupancies)
    {
        return ProxyHelpers::getCurrentOccupancy($occupancies);
    }

    public function getCurrentIncome($incomes)
    {
        return ProxyHelpers::getCurrentIncome($incomes);
    }

    public function getTimeInEmploymentMonths($incomes)
    {
        return ProxyHelpers::getTimeInEmploymentMonths($incomes);
    }

    public function getTimeInEmploymentYears($incomes)
    {
        $months = $this->getTimeInEmploymentMonths($incomes);

        return $months / 12;
    }

    public function getTermMonthsCurrentResidential($occupancies)
    {
        return ProxyHelpers::getTermCurrentResidential($occupancies);
    }

    public function getTermYearsCurrentResidential($occupancies)
    {
        $months = $this->getTermMonthsCurrentResidential($occupancies);

        return $months / 12;
    }
    
    public function getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, $balloon)
    {
        return round(ProxyHelpers::RATE($termInMonths, $monthlyPayment, $amountFinance, $balloon) * 12 * 100, 2);
    }
    
    // and so on..    
}

```

4. `resources\files\lookup\lenders\NewLender\enum.php`

```php
<?php

// * Lender Name Nodifi value => API value

return [
    
    // insert your enum mapping here

];

```

This enum file will be the mapping of the Lender enums vs Nodifi enums. The terms can be also mapped here. Update this enum file to look like something like this:

```php
<?php

    // * New Lender Nodifi value => API value

return [

    'residential_status' => [
        'Mortgage - Owner Occupied' => 'mortgaged',
        'Own Outright' => 'owner',
        'Employer Provided' => 'other',
        'Renter - Agent' => 'renting',
        'Renter - Private' => 'renting',
        'Living With Parents' => 'boarding_with_parents',
        'Boarder' => 'boarding_other',
    ],
    'gender' => [
        'Female' => 'f',
        'Male' => 'm',
    ],
    'marital_status' => [
        'Single' => 'single',
        'Married' => 'married',
        'DeFacto' => 'de_facto',
        'Separated' => 'separated',
        'Divorced' => 'divorced',
        'Widowed' => 'widowed',
    ],
    'income_type' => [
        'Age Pension' => 'Pension',
        'Carer Allowance' => 'Benefits',
        'Child Care Benefit' => 'Benefits',
        'Defence Service Pension' => 'Pension',
        'Disability Support Pension' => 'Pension',
        'Family Allowance' => 'Benefits',
        'Family Tax Benefit' => 'Benefits',
        'Newstart' => 'Benefits',
        'Other Benefits' => 'Benefits',
        'Parenting Payments' => 'Benefits',
        'Widows Allowance' => 'Benefits',
        'Youth Allowance' => 'Benefits',
        'Child Support' => 'Other',
        'Dividends' => 'Other',
        'Other Investment' => 'Other',
        'Private Pension' => 'Other',
        'Private Pension' => 'Pension',
        'Rental Income' => 'Rent',
        'Superannuation' => 'Other',
        'Other Income' => 'Other',
        'Income Protection Payment' => 'Other',
        'Workers Compensation' => 'Other',
    ],
    
    // terms and conditions
    'access_seeker_authorisation' => [
        'individual' => 'now-access-001',
        'joint'      => 'now-access-002'
    ],
    
    'accuracy_acknowledgement' => [
        'individual' => 'now-accuracy-001',
        'joint'      => 'now-accuracy-002'
    ],
    
    'privacy_consent_provided' => [
        'individual' => 'now-privacy-001',
        'joint'      => 'now-privacy-002'
    ],
    
    'discretionary_expenses_acknowledgement' => [
        'individual' => 'now-discretionary-expenses-001',
        'joint'      => 'now-discretionary-expenses-002'
    ],
    
    'electronic_communication_acknowledgement' => [
        'individual' => 'now-electronic-communication-001',
        'joint'      => 'now-electronic-communication-002'
    ],
    
    'equifax_ve_acknowledgement' => [
        'individual' => 'now-equifax-verification-exchange-001',
        'joint'      => 'now-equifax-verification-exchange-002'
    ],
    
    // and so on..    

```

<a name="step3-config"></a>


5. `config\lenders.php` - This config file consists of all available lenders in the platform. This file will be updated and the generated lender will be append to the bottom. See more details **[here](/{{route}}/{{version}}/lenders/new-nod-lender#step-1)**. So in our case it will look like this:

```php
<?php

/**
 * lender-key-name => ['lender-logo','Lender Name','ClassName']
 * NOTE: ClassName is required to all api-* lender keys
 */

return [
    'nod-asset-angle'            => ['lender-logo-angle', 'Angle', ''],
    'nod-asset-anz-edge'         => ['lender-logo-anz', 'ANZ Edge', ''],
    'nod-asset-anz-other-wheels' => ['lender-logo-anz', 'ANZ Other Edge', ''],
    'nod-asset-macquarie'        => ['lender-logo-mcquarie', 'Macquarie', ''],
    'nod-asset-pepper'           => ['lender-logo-pepper', 'Pepper', ''],
    'nod-asset-metro'            => ['lender-logo-metro', 'Metro', ''],
    'nod-asset-capital'          => ['lender-logo-capital', 'Capital', ''],
    'nod-asset-first-mac'        => ['lender-logo-firstmac', 'First Mac', ''],
    'nod-asset-nab'              => ['lender-logo-nab', 'Nab', 'Asset'],
    'nod-asset-westpac'          => ['lender-logo-westpac', 'Westpac', ''],
    'nod-asset-plenti'           => ['lender-logo-plenti', 'Plenti', ''],
    'nod-asset-pepper-consumer'  => ['lender-logo-pepper', 'Pepper Consumer', ''],
    'nod-asset-liberty'          => ['lender-logo-liberty', 'Liberty', ''],
    'nod-asset-ammf'             => ['lender-logo-ammf', 'AMMF', ''],
    'nod-asset-afs'              => ['lender-logo-afs', 'AFS', ''],
    'nod-asset-latitude'         => ['lender-logo-latitude', 'Latitude', ''],
    'nod-asset-wisr-auto'        => ['lender-logo-wisr', 'Wisr Auto', ''],
    'nod-asset-resimac'          => ['lender-logo-resimac', 'Resimac', ''],
    'nod-asset-morris'           => ['lender-logo-morris', 'Morris', ''],
    'nod-personal-wisr'          => ['lender-logo-wisr', 'Wisr PL', ''],
    
    'api-personal-society-one'   => ['lender-logo-society','Society One', 'SubmitApplication'],
    'api-personal-plenti'        => ['lender-logo-plenti','Plenti', 'SubmitApplication'], 
    'api-personal-now-finance'   => ['lender-logo-nowfinance','Now Finance', 'SubmitApplication'],
    'api-asset-plenti'           => ['lender-logo-plenti', 'Plenti', 'SubmitApplication'],
    // generated lender
    'api-personal-new-lender'  => ['lender-logo-newlender', 'New Lender', 'SubmitApplication'],
];

```

<a name="step-4"></a>

### Step 4 - Payload

Ask the FE to add the new NOD lender to the payload of all component that are calling the `run-quote` endpoint. It follows this format:

```json
{
    "data": {
        "type": "resource-name",
        "id": "resource_id",
        "attributes": {}
    },
    "meta": {
        "service": {
            "data": {
                "lenders": {
                    ...
                    "lender-key-name": {
                        "include": "Yes"
                    }
                    ...
                }
            }
        }
    }
}
```

> {info}
> **NOTE:** `lender-key-name` is the lender key generated in config file see **[Step 3](#step3-config)**.

<a name="step-5"></a>

### Step 4 - Refresh Config Cache

> {warning}
> You will need to refresh the cache so that the new config will be set.


```bash
php artisan config:cache
```