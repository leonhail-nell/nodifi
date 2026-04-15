<?php

use App\Gateways\MockGatewayServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\AwsServiceProvider;
use App\Providers\BladeDirectivesProvider;
use App\Providers\BoxApiServiceProvider;
use App\Providers\CollectionServiceProvider;
use App\Providers\DataDogProvider;
use App\Providers\DirectIntegrationsProvider;
use App\Providers\DocumentsServiceProvider;
use App\Providers\EventServiceProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\GoogleDriveServiceProvider;
use App\Providers\HorizonServiceProvider;
use App\Providers\InsightsServiceProvider;
use App\Providers\IntegrationsProvider;
use App\Providers\LaravelDataProvider;
use App\Providers\LodataServiceProvider;
use App\Providers\MacroServiceProvider;
use App\Providers\NovaServiceProvider;
use App\Providers\PennantServiceProvider;
use App\Providers\SalesforceServiceProvider;
use App\Providers\ScrambleServiceProvider;
use App\Providers\SMSServiceProvider;
use App\Providers\StringableServiceProvider;
use App\Providers\ValidationServiceProvider;
use Laravel\Passport\PassportServiceProvider;

return [
    AppServiceProvider::class,
    PassportServiceProvider::class,
    AwsServiceProvider::class,
    EventServiceProvider::class,
    HorizonServiceProvider::class,
    FortifyServiceProvider::class,
    NovaServiceProvider::class,
    SalesforceServiceProvider::class,
    ValidationServiceProvider::class,
    DataDogProvider::class,
    CollectionServiceProvider::class,
    GoogleDriveServiceProvider::class,
    BoxApiServiceProvider::class,
    StringableServiceProvider::class,
    IntegrationsProvider::class,
    PennantServiceProvider::class,
    LodataServiceProvider::class,
    DocumentsServiceProvider::class,
    LaravelDataProvider::class,
    MacroServiceProvider::class,
    SMSServiceProvider::class,
    ScrambleServiceProvider::class,
    InsightsServiceProvider::class,
    BladeDirectivesProvider::class,
    DirectIntegrationsProvider::class,
    MockGatewayServiceProvider::class,
];
