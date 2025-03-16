<?php

declare(strict_types=1);

use App\Documents\Enums\PdfGenerator;
use App\Equifax\CompanyFileCurrent\SaloonRequests\CompanyFileCurrentRequest;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitCompanyFileCurrent;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;

use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksPdfGenerator;

use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class, MocksPdfGenerator::class)
    ->group('Equifax');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);
});

it('authenticates the endpoint', function () {
    postJson(route('api.v2.equifax-reports.company-file-current'))->assertUnauthorized();
});

it('authorises the endpoint', function () {
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => false,
        ],
    ]);

    postJson(route('api.v2.equifax-reports.company-file-current'), [
        'acn' => '000425865',
    ], $this->authenticateAs($this->user)
    )->assertForbidden();
});

it('dispatches the submit company file current job', function () {
    Bus::fake(SubmitCompanyFileCurrent::class);

    $response = postJson(route('api.v2.equifax-reports.company-file-current'), [
        'acn' => '000425865',
    ], $this->authenticateAs($this->user)
    )->assertCreated();

    expect($body = $response->json())
        ->id->not->toBeNull()
        ->description->toBe('ACN: 000 425 865')
        ->reportType->toBe(ReportType::CompanyFileCurrent->value)
        ->status->toBe(Status::Pending->value)
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull();

    Bus::assertDispatched(function (SubmitCompanyFileCurrent $job) use ($body) {
        return $job->report->id === $body['id'];
    });
});

it('validates acn in the request', function () {
    Bus::fake(SubmitCompanyFileCurrent::class);

    $response = postJson(route('api.v2.equifax-reports.company-file-current'), [
        'acn' => '123456789',
    ],
        $this->authenticateAs($this->user)
    )->assertUnprocessable();

    Bus::assertNotDispatched(SubmitCompanyFileCurrent::class);
});

it('generates company file current pdf', function (
    string $fixture,
    string $acn,
) {
    Date::setTestNow('2024-12-04 03:00:48');
    Storage::fake();
    Saloon::fake([
        CompanyFileCurrentRequest::class => MockResponse::fixture("equifax/company-file-current/{$fixture}"),
    ]);

    $this->mockPdfGeneratorWithNoContent(PdfGenerator::Gotenberg);

    postJson(route('api.v2.equifax-reports.company-file-current'), [
        'acn' => $acn,
    ], $this->authenticateAs($this->user))
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($acn) {
            $equifaxReport = EquifaxReport::find($response->json()['id']);
            expect($equifaxReport)
                ->equifax_id->not->toBeEmpty()
                ->report_type->toBe(ReportType::CompanyFileCurrent)
                ->status->toBe(Status::Complete)
                ->response->not->toBeNull()
                ->pdf_path->toBe("equifax/cfc/{$equifaxReport->equifax_id}/Company File Current of {$acn}.pdf");

            Storage::assertExists(sprintf(
                'equifax/cfc/%s/%s.pdf',
                $equifaxReport->equifax_id,
                "Company File Current of {$acn}"
            ));
        });
})->with([
    'Alloy Orange Beach Ridge Chartreuse Traditional Bolean Birch Ltd' => [
        'alloy-orange-beach-ride-response',
        '600818737',
    ],
    'Arsenic Channel Vampire Squid Pty Ltd' => [
        'arsenic-channel-vampire-response',
        '600818755',
    ],
    'Bakram Pulverizing-And-Sifting Operator Ltd.' => [
        'bakram-pulverizing-response',
        '600819056',
    ],
    'Ball Blue Butte Coffee Bur Oak Pty Ltd' => [
        'ball-blue-butte-coffee-response',
        '600819001',
    ],
    'Bfc Laos Lava Lake Wide Pty Ltd' => [
        'bfc-laos-lava-lake-response',
        '600819010',
    ],
    'Bhawandeep Brine Supervisor Ltd.' => [
        'bhawandeep-brine-supervisor-response',
        '600819127',
    ],
    'Bottle Green Islet Mockingbird Pty Ltd' => [
        'bottle-green-islet-response',
        '600819038',
    ],
    'Buk Tunisia Sinkhole Wide Pty Ltd' => [
        'buk-tunisia-sinkhole-response',
        '600819047',
    ],
    'Celadon Blue Harbor Electric Blue Lemon Ltd' => [
        'celadon-blue-harbor-electric-response',
        '600818899',
    ],
    'Charm Pink Nunatak Midnight Green Eagle Green Brown Daisy Ltd' => [
        'charm-pink-nunatak-response',
        '600819190',
    ],
    'Chrome Yellow Lava Field Penguin Trust' => [
        'chrome-yellow-lava-field-response',
        '050361987',
    ],
    'Cosmic Latte River Island Dark Slate Gray Silky Dogwood Pty Ltd' => [
        'cosmic-latte-river-response',
        '600819092',
    ],
    'Dark Lavender Peninsula Electric Indigo Poison Ivy Pty Ltd' => [
        'dark-lavender-peninsula-response',
        '600819136',
    ],
    'Deep Carrot Orange Rift Valley Bedbug Pty Ltd' => [
        'deep-carrot-orange-response',
        '600819494',
    ],
    'Dietlinde Whipped-Topping Finisher Pty. Ltd.' => [
        'dietlinde-whipped-topping-response',
        '600819403',
    ],
    'Earth Yellow Pond Mango Tango Grape Pty Ltd' => [
        'earth-yellow-pond-response',
        '600819672',
    ],
    'Edrain School Child-Care Attendant Pty. Ltd.' => [
        'edrain-school-child-response',
        '600819752',
    ],
    'Evd Australia Dell Wide Pty Ltd' => [
        'evd-australia-dell-response',
        '600819761',
    ],
    'Fcz Guadeloupe Gully Wide Pty Ltd' => [
        'fcz-guadeloupe-gully-response',
        '600819770',
    ],
    'Forest Green Web Crevasse Boa Ltd' => [
        'forest-green-web-response',
        '600819181',
    ],
    'Foz Turkmenistan Pond Wide Pty Ltd' => [
        'foz-turkmenistan-pond-response',
        '600819878',
    ],
    'Ginger Cove Bass Pty Ltd' => [
        'ginger-cove-bass-response',
        '600819896',
    ],
    'Gup Bindery-Machine Feeder-Offbearer Pty. Ltd.' => [
        'gup-bindery-machine-response',
        '600819903',
    ],
    'Lad Germany Sandbar Wide Pty Ltd' => [
        'lad-germany-sandbar-response',
        '600819921',
    ],
    'Lime Web X11 Green Sea Coquelicot Corn Sow Thistle Pty Ltd' => [
        'lime-web-x11-response',
        '600819538',
    ],
    'Medium Tuscan Red Guyot Hot Pink Honey Mesquite Ltd' => [
        'medium-tuscan-red-response',
        '600819225',
    ],
    'Mureed Forge-Shop-Machine Repairer Pty. Ltd.' => [
        'mureed-forge-shop-response',
        '600819565',
    ],
    'Pale Aqua Oceanic Ltd' => [
        'pale-aqua-oceanic-response',
        '600819243',
    ],
    'Pastel Purple Guyot Leech Ltd' => [
        'pastel-purple-response',
        '600819261',
    ],
    'Payne S Grey Current Sky Magenta Devils Nose Pty Ltd' => [
        'payne-s-grey-response',
        '050241159',
    ],
    'Peru Beach Ridge Pastel Gray Blunt Leaved Milkweed Pty Ltd' => [
        'peru-beach-ridge-response',
        '600819592',
    ],
    'Railesh Chief Catalyst Operator Pty. Ltd.' => [
        'railesh-chief-catalyst-response',
        '600819609',
    ],
    'Saddle Brown Lava Dome Crane Fly Pty Ltd' => [
        'saddle-brown-lava-response',
        '600819645',
    ],
    'Taupe Gray Oxbow Lake Water Buffalo Ltd' => [
        'taupe-gray-oxbow-response',
        '600819305',
    ],
    'Topa Mixing-Tank Operator Ltd.' => [
        'topa-mixing-tank-response',
        '600819314',
    ],
    'Raine & Horne Pty. Limited' => [
        'raine-horne-pty-response',
        '003625634',
    ],
    'Golden West Network Pty. Limited' => [
        'golden-west-network-response',
        '008681196',
    ],
    'Commonwealth Fleet Lease Pty. Limited' => [
        'commonwealth-fleet-lease-response',
        '003429356',
    ],
]);
