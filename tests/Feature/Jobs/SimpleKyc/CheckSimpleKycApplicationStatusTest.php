<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs\SimpleKyc;

use App\Jobs\CheckSimpleKycApplicationStatus;
use App\Models\Application\KycLookup;
use App\Nodifi\Enum\Kyc\LookupStatus;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Saloon;
use Saloon\Http\Faking\MockResponse;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles a successful lookup', function () {
    Bus::fake([
        CheckSimpleKycApplicationStatus::class,
    ]);

    Saloon::fake([
        // First execution
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-getApplicationData-rosa-veritas'), 200),
    ]);

    $kycLookup = KycLookup::factory()->inProgress()->create([
        'entity' => 'ROSA VERITAS INC',
        'abn' => '54007507002',
        'acn' => null,
    ]);

    App::make(CheckSimpleKycApplicationStatus::class, [
        'kycLookup' => $kycLookup,
    ])->handle(App::make(Client::class));

    tap($kycLookup->refresh(), function (KycLookup $kycLookup) {
        $this->assertTrue($kycLookup->isComplete());
        $this->assertTrue($kycLookup->isFinalised());

        $this->assertSame('54007507002', $kycLookup->abn);
        $this->assertSame('007507002', $kycLookup->acn);
    });

    Bus::assertNotDispatched(CheckSimpleKycApplicationStatus::class);
});

it('does not send request if lookup is finalised', function (LookupStatus $status) {
    Saloon::fake([
        '*' => MockResponse::make([], 200),
    ]);

    App::make(CheckSimpleKycApplicationStatus::class, [
        'kycLookup' => KycLookup::factory()->make([
            'status' => $status,
        ]),
    ])->handle(App::make(Client::class));

    Saloon::assertNothingSent();
})->with([
    'Complete' => [LookupStatus::Complete],
    'Failed' => [LookupStatus::Failed],
    'Expired' => [LookupStatus::Expired],
]);

it('expires a lookup after a timeout', function () {
    Bus::fake([
        CheckSimpleKycApplicationStatus::class,
    ]);

    Carbon::setTestNow('2023-04-19 11:24:00');

    Saloon::fake([
        // First execution
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid-incomplete'), 400),

        // Second execution
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid-incomplete'), 400),
    ]);

    $kycLookup = KycLookup::factory()->pending()->create();

    App::make(CheckSimpleKycApplicationStatus::class, [
        'kycLookup' => $kycLookup,
    ])->handle(App::make(Client::class));

    tap($kycLookup->refresh(), function (KycLookup $kycLookup) {
        $this->assertTrue($kycLookup->status === LookupStatus::InProgress);
        $this->assertFalse($kycLookup->isFinalised());
        $this->assertFalse($kycLookup->isComplete());
        $this->assertFalse($kycLookup->shouldExpire());
    });

    $this->travel((KycLookup::EXPIRE_IN_MINUTES * 60) + 1)->seconds();

    App::make(CheckSimpleKycApplicationStatus::class, [
        'kycLookup' => $kycLookup,
    ])->handle(App::make(Client::class));

    tap($kycLookup->refresh(), function (KycLookup $kycLookup) {
        $this->assertTrue($kycLookup->status === LookupStatus::Expired);
        $this->assertTrue($kycLookup->isFinalised());
        $this->assertFalse($kycLookup->isComplete());
    });

    Bus::assertDispatchedTimes(function (CheckSimpleKycApplicationStatus $job) use ($kycLookup) {
        return $job->kycLookup->is($kycLookup)
            && $job->delay->equalTo(Date::parse('2023-04-19 11:24:15'));
    }, 1);
});

it('fails the lookup on error response', function () {
    Bus::fake([
        CheckSimpleKycApplicationStatus::class,
    ]);

    Saloon::fake([
        // First execution
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
    ]);

    $kycLookup = KycLookup::factory()->pending()->create();

    App::make(CheckSimpleKycApplicationStatus::class, [
        'kycLookup' => $kycLookup,
    ])->handle(App::make(Client::class));

    tap($kycLookup->refresh(), function (KycLookup $kycLookup) {
        $this->assertTrue($kycLookup->status === LookupStatus::Failed);
        $this->assertTrue($kycLookup->isFinalised());
        $this->assertFalse($kycLookup->isComplete());
    });

    Bus::assertNotDispatched(CheckSimpleKycApplicationStatus::class);
});
