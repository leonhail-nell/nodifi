<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyData;
use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\Data\Responses\OrganisationData;
use App\Equifax\CompanyFileCurrent\Data\Responses\RegistrySummaryData;
use App\Equifax\CompanyFileCurrent\Data\Responses\ShareStructureData;
use App\Equifax\Enums\YesNo;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps company file current data correctly', function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');

    expect(CompanyFileCurrentData::fromCompanyFileCurrent($xml))
        ->equifaxId->toBe('241203-81644-3B382')
        ->searchDate->toDateString()->toBe('2024-07-16')
        ->hasExternalAdminDocuments->toBe(YesNo::Yes)
        ->registrySummary->toBeInstanceOf(RegistrySummaryData::class)
        ->company->toBeInstanceOf(CompanyData::class)
        ->organisation->toBeInstanceOf(OrganisationData::class)
        ->addresses->toHaveCount(2)
        ->officers->toHaveCount(5)
        ->shareStructure->toBeInstanceOf(ShareStructureData::class)
        ->shareHoldings->toHaveCount(2)
        ->documents->toHaveCount(2)
        ->externalAdminDocuments->toHaveCount(2)
        ->preAsicDocuments->toHaveCount(1)
        ->financialReports->toHaveCount(1)
        ->annualReturns->toHaveCount(1)
        ->charges->toHaveCount(1)
        ->generalMessages->toHaveCount(1)
        ->adversePresent->toBeTrue();
});

it('maps general messages correctly', function (
    string $fixture,
    string $expected,
) {
    $xml = $this->xmlFixture("equifax/company-file-current/{$fixture}");

    expect($dto = CompanyFileCurrentData::fromCompanyFileCurrent($xml)->generalMessages)
        ->toHaveCount(1)
        ->and($dto->first())
        ->toBe($expected);
})->with([
    'Company Alloy Orange' => [
        'alloy-orange-beach-ride-response',
        "COMPANY DETAILS WERE EXTRACTED FROM ASIC'S SYSTEM ON 13/10/2024 AT 14:40",
    ],
    'Company Lad Germany Sandbar' => [
        'lad-germany-sandbar-wide-response',
        "COMPANY DETAILS WERE EXTRACTED FROM ASIC'S SYSTEM ON 02/02/2024 AT 18:04",
    ],
]);

it('returns multiple general messages', function () {
    $xml = $this->xmlFixture('equifax/company-file-current/arsenic-response');

    expect($dto = CompanyFileCurrentData::fromCompanyFileCurrent($xml)->generalMessages)
        ->toHaveCount(2)
        ->and($dto[0])
        ->toBe("COMPANY DETAILS WERE EXTRACTED FROM ASIC'S SYSTEM ON 08/10/2024 AT 21:33")
        ->and($dto[1])
        ->toBe('This company is registered as a charity with the Australian Charities and Not-for-Profits Commission (ACNC). For further information on the charity, including the address for service, details of responsible persons (for example company directors)and financial reports, search the Charities register at www.acnc.gov.au.');
});

it('ensures it maps the company file current data correctly', function (
    string $fixture,
) {
    $xml = $this->xmlFixture("equifax/company-file-current/{$fixture}");

    expect(CompanyFileCurrentData::fromCompanyFileCurrent($xml))
        ->toBeInstanceOf(CompanyFileCurrentData::class);
})->with([
    'Alloy Orange Beach Ridge Chartreuse Traditional Bolean Birch Ltd' => 'alloy-orange-beach-ride-response',
    'Arsenic Channel Vampire Squid Pty Ltd' => 'arsenic-response',
    'Bakram Pulverizing-And-Sifting Operator Ltd.' => 'bakram-pulverizing-response',
    'Ball Blue Butte Coffee Bur Oak Pty Ltd' => 'ball-blue-butte-coffee-response',
    'Bfc Laos Lava Lake Wide Pty Ltd' => 'bfc-laos-lava-lake-response',
    'Bhawandeep Brine Supervisor Ltd.' => 'bhawandeep-brine-supervisor-response',
    'Bottle Green Islet Mockingbird Pty Ltd' => 'bottle-green-islet-response',
    'Buk Tunisia Sinkhole Wide Pty Ltd' => 'buk-tunisia-sinkhole-response',
    'Celadon Blue Harbor Electric Blue Lemon Ltd' => 'celadon-blue-harbor-electric-response',
    'Charm Pink Nunatak Midnight Green Eagle Green Brown Daisy Ltd' => 'charm-pink-nunatak-response',
    'Chrome Yellow Lava Field Penguin Trust' => 'chrome-yellow-lava-field-response',
    'Cosmic Latte River Island Dark Slate Gray Silky Dogwood Pty Ltd' => 'cosmic-latte-river-response',
    'Dark Lavender Peninsula Electric Indigo Poison Ivy Pty Ltd' => 'dark-lavender-peninsula-response',
    'Deep Carrot Orange Rift Valley Bedbug Pty Ltd' => 'deep-carrot-orange-response',
    'Dietlinde Whipped-Topping Finisher Pty. Ltd.' => 'dietlinde-whipped-topping-response',
    'Earth Yellow Pond Mango Tango Grape Pty Ltd' => 'earth-yellow-pond-response',
    'Edrain School Child-Care Attendant Pty. Ltd.' => 'edrain-school-child-response',
    'Evd Australia Dell Wide Pty Ltd' => 'evd-australia-dell-response',
    'Fcz Guadeloupe Gully Wide Pty Ltd' => 'fcz-guadeloupe-gully-response',
    'Forest Green Web Crevasse Boa Ltd' => 'forest-green-web-response',
    'Foz Turkmenistan Pond Wide Pty Ltd' => 'foz-turkmenistan-pond-response',
    'Ginger Cove Bass Pty Ltd' => 'ginger-cove-bass-response',
    'Gup Bindery-Machine Feeder-Offbearer Pty. Ltd.' => 'gup-bindery-machine-response',
    'Lad Germany Sandbar Wide Pty Ltd' => 'lad-germany-sandbar-wide-response',
    'Lime Web X11 Green Sea Coquelicot Corn Sow Thistle Pty Ltd' => 'lime-web-x11-response',
    'Medium Tuscan Red Guyot Hot Pink Honey Mesquite Ltd' => 'medium-tuscan-red-response',
    'Mureed Forge-Shop-Machine Repairer Pty. Ltd.' => 'mureed-forge-shop-response',
    'Pale Aqua Oceanic Ltd' => 'pale-aqua-oceanic-response',
    'Pastel Purple Guyot Leech Ltd' => 'pastel-purple-response',
    'Payne S Grey Current Sky Magenta Devils Nose Pty Ltd' => 'payne-s-grey-response',
    'Peru Beach Ridge Pastel Gray Blunt Leaved Milkweed Pty Ltd' => 'peru-beach-ridge-response',
    'Railesh Chief Catalyst Operator Pty. Ltd.' => 'railesh-chief-catalyst-response',
    'Saddle Brown Lava Dome Crane Fly Pty Ltd' => 'saddle-brown-lava-response',
    'Taupe Gray Oxbow Lake Water Buffalo Ltd' => 'taupe-gray-oxbow-response',
    'Topa Mixing-Tank Operator Ltd.' => 'topa-mixing-tank-response',
    'Raine & Horne Pty. Limited' => 'raine-horne-pty-response',
    'Golden West Network Pty. Limited' => 'golden-west-network-response',
    'Commonwealth Fleet Lease Pty. Limited' => 'commonwealth-fleet-lease-response',
]);
