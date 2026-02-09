<?php

declare(strict_types=1);

use App\Enums\Platform;
use App\Models\Application\PlatformDomain;
use App\User;
use Database\Seeders\Tenant\GroupSeeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Context;
use Laravel\Fortify\Fortify;
use Tests\TenantedTestCase;

use function Pest\Laravel\call;
use function Pest\Laravel\post;

uses(TenantedTestCase::class)->group('Platform');

beforeEach(function () {
    $this->seed(GroupSeeder::class);
});

describe('Platform authentication', function () {
    it('can login to base nodifi platform', function () {
        User::factory()->active()->create([
            'email' => 'nodifi@nodifi.test',
        ]);

        post(route('login'), [
            Fortify::username() => 'nodifi@nodifi.test',
            'password' => 'secret',
        ])->assertSessionHasNoErrors();

        expect(Auth::check())->toBeTrue();
        expect(Auth::user())->email->toBe('nodifi@nodifi.test');
        expect(Context::has('platform'))->toBeFalse();
    });

    it('allows base nodifi user to login to nodifi portal', function () {
        User::factory()->active()->create([
            'email' => 'nodifi@nodifi.test',
        ]);

        post('http://nodifi-portal.test/login', [
            Fortify::username() => 'nodifi@nodifi.test',
            'password' => 'secret',
        ])->assertSessionHasNoErrors();

        expect(Auth::check())->toBeTrue();
        expect(Auth::user())->email->toBe('nodifi@nodifi.test');
        expect(Context::get('platform'))->type->toBe(Platform::Nodifi);
    });

    it('cannot login an inactive user to base nodifi platform', function () {
        User::factory()->inactive()->create([
            'email' => 'nodifi@nodifi.test',
        ]);

        post(route('login'), [
            Fortify::username() => 'nodifi@nodifi.test',
            'password' => 'secret',
        ])->assertSessionHasErrors('email');

        expect(Auth::check())->toBeFalse();
        expect(Auth::user())->toBeNull();
        expect(Context::has('platform'))->toBeFalse();
    });

    it('can login to asset finance exchange', function () {
        User::factory()->active()->afx()->create([
            'email' => 'afx@nodifi.test',
        ]);

        call('POST', 'http://asset-finance-exchange.test/login', [
            Fortify::username() => 'afx@nodifi.test',
            'password' => 'secret',
        ])->assertSessionHasNoErrors();

        expect(Auth::check())->toBeTrue();
        expect(Auth::user())->email->toBe('afx@nodifi.test');
        expect(Context::get('platform'))->type->toBe(Platform::Afx);
    });

    it('can login to introducer portal', function () {
        /** @var \App\User */
        $user = User::factory()->active()->introducer()->create([
            'email' => 'introducer@nodifi.test',
        ]);

        call('POST', 'http://portal.introducer.test/login', [
            Fortify::username() => 'introducer@nodifi.test',
            'password' => 'secret',
        ])->assertSessionHasNoErrors();

        expect(Auth::check())->toBeTrue();
        expect(Auth::user())->email->toBe('introducer@nodifi.test');
        expect(Context::get('platform'))->type->toBe(Platform::IntroducerPortal);
        expect(Context::get('platform-group'))->is($user->defaultGroup->destinationGroup);
    });

    it('can login to customer portal', function () {
        /** @var \App\User */
        $user = User::factory()->active()->customer()->create([
            'email' => 'customer@nodifi.test',
        ]);

        PlatformDomain::updateOrCreate([
            'domain' => 'portal.customer.squirtle',
            'platform_id' => Platform::CustomerPortal->id(),
        ], [
            'group_id' => $user->defaultGroup->id,
        ]);

        call('POST', 'http://portal.customer.squirtle/login', [
            Fortify::username() => 'customer@nodifi.test',
            'password' => 'secret',
        ])->assertSessionHasNoErrors();

        expect(Auth::check())->toBeTrue();
        expect(Auth::user())->email->toBe('customer@nodifi.test');
        expect(Context::get('platform'))->type->toBe(Platform::CustomerPortal);
    });

    it('can login to nodifi portal', function () {
        User::factory()->active()->nodifi()->create([
            'email' => 'nodifi@nodifi.test',
        ]);

        call('POST', 'http://nodifi-portal.test/login', [
            Fortify::username() => 'nodifi@nodifi.test',
            'password' => 'secret',
        ])->assertSessionHasNoErrors();

        expect(Auth::check())->toBeTrue();
        expect(Auth::user())->email->toBe('nodifi@nodifi.test');
        expect(Context::get('platform'))->type->toBe(Platform::Nodifi);
    });

    it('disallows base nodifi user logging into platforms', function (string $endpoint) {
        $user = User::factory()->active()->create();

        call('POST', $endpoint, [
            Fortify::username() => $user->email,
            'password' => 'secret',
        ])->assertSessionHasErrors('email');

        expect(Auth::check())->toBeFalse();
        expect(Auth::user())->toBeNull();
    })->with([
        'Asset Finance Exchange' => [
            'http://asset-finance-exchange.test/login',
        ],
        'Introducer Portal' => [
            'http://portal.introducer.test/login',
        ],
        'Customer Portal' => [
            'http://portal.customer.test/login',
        ],
    ]);

    it('disallows asset finance exchange user logging into other platform', function (string $endpoint) {
        $user = User::factory()->afx()->create();

        call('POST', $endpoint, [
            Fortify::username() => $user->email,
            'password' => 'secret',
        ])->assertSessionHasErrors('email');

        expect(Auth::check())->toBeFalse();
        expect(Auth::user())->toBeNull();
    })->with([
        'Introducer Portal' => [
            'http://portal.introducer.test/login',
        ],
        'Nodifi Portal' => [
            'http://nodifi-portal.test/login',
        ],
        'Customer Portal' => [
            'http://portal.customer.test/login',
        ],
    ]);

    it('disallows nodifi portal user logging into other platform', function (string $endpoint) {
        $user = User::factory()->nodifi()->create();

        call('POST', $endpoint, [
            Fortify::username() => $user->email,
            'password' => 'secret',
        ])->assertSessionHasErrors('email');

        expect(Auth::check())->toBeFalse();
        expect(Auth::user())->toBeNull();
    })->with([
        'Asset Finance Exchange' => [
            'http://asset-finance-exchange.test/login',
        ],
        'Introducer Portal' => [
            'http://portal.introducer.test/login',
        ],
        'Nodifi' => [
            'http://nodifi.testing.localhost/login',
        ],
        'Customer Portal' => [
            'http://portal.customer.test/login',
        ],
    ]);

    it('disallows introducer portal user logging into other platform', function (string $endpoint) {
        $user = User::factory()->introducer()->create();

        call('POST', $endpoint, [
            Fortify::username() => $user->email,
            'password' => 'secret',
        ])->assertSessionHasErrors('email');

        expect(Auth::check())->toBeFalse();
        expect(Auth::user())->toBeNull();
    })->with([
        'Asset Finance Exchange' => [
            'http://asset-finance-exchange.test/login',
        ],
        'Nodifi' => [
            'http://nodifi.testing.localhost/login',
        ],
        'Nodifi Portal' => [
            'http://nodifi-portal.test/login',
        ],
        'Customer Portal' => [
            'http://portal.customer.test/login',
        ],
    ]);

    it('disallows introducer portal user logging into a different introducer portal', function () {
        $user = User::factory()->active()->introducer()->create();

        User::factory()->active()->introducer('pilot.introducer.test')->create();

        call('POST', 'http://pilot.introducer.test/login', [
            Fortify::username() => $user->email,
            'password' => 'secret',
        ])->assertSessionHasErrors('email');

        expect(Auth::check())->toBeFalse();
        expect(Auth::user())->toBeNull();
    });

    it('disallows login for a user without a password set', function (callable $factory, string $endpoint) {
        $user = $factory()->create([
            'password' => null,
        ]);

        call('POST', $endpoint, [
            Fortify::username() => $user->email,
            'password' => 'secret',
        ])->assertSessionHasErrors('email');

        expect(Auth::check())->toBeFalse();
        expect(Auth::user())->toBeNull();
    })->with([
        'Asset Finance Exchange' => [
            fn () => User::factory()->active()->afx(),
            'http://asset-finance-exchange.test/login',
        ],
        'Introducer Portal' => [
            fn () => User::factory()->active()->introducer(),
            'http://portal.introducer.test/login',
        ],
        'Nodifi' => [
            fn () => User::factory()->active(),
            'http://nodifi.testing.localhost/login',
        ],
        'Nodifi Portal' => [
            fn () => User::factory()->active()->nodifi(),
            'http://nodifi-portal.test/login',
        ],
        'Customer Portal' => [
            fn () => User::factory()->active()->customer(),
            'http://portal.customer.test/login',
        ],
    ]);

    it('disallows login for inactive groups', function (callable $factory, string $endpoint) {
        $user = $factory()->create();

        $user->defaultGroup?->update([
            'active' => 0,
        ]);

        call('POST', $endpoint, [
            Fortify::username() => $user->email,
            'password' => 'secret',
        ])->assertSessionHasErrors('email');

        expect(Auth::check())->toBeFalse();
        expect(Auth::user())->toBeNull();
    })->with([
        'Introducer Portal' => [
            fn () => User::factory()->active()->introducer(),
            'http://portal.introducer.test/login',
        ],
        'Asset Finance Exchange' => [
            fn () => User::factory()->active()->afx(),
            'http://asset-finance-exchange.test/login',
        ],
        'Nodifi Portal' => [
            fn () => User::factory()->active()->nodifi(),
            'http://nodifi-portal.test/login',
        ],
        'Customer Portal' => [
            fn () => User::factory()->active()->customer(),
            'http://portal.customer.test/login',
        ],
    ]);
});
