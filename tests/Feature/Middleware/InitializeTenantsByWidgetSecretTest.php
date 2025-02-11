<?php

declare(strict_types=1);

namespace Tests\Feature\Middleware;

use App\Http\Middleware\InitializeTenancyByWidgetSecret;
use App\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Stancl\Tenancy\Facades\Tenancy;
use Tests\TenantedTestCase;

class InitializeTenantsByWidgetSecretTest extends TenantedTestCase
{
    #[Test]
    public function it_runs_in_central_context(): void
    {
        $secret = Crypt::encryptString(implode('.', [
            tenant()->id,
            $this->resolveActor('admin')->groups->first()->id,
            $this->resolveActor('admin')->id,
        ]));

        Tenancy::central(function () use ($secret) {
            Route::post('initialize-tenancy-by-widget-secret-test', function () {
                return response('ok', 200);
            })
                ->middleware(InitializeTenancyByWidgetSecret::class)
                ->name('test-route');

            $this->postJson('initialize-tenancy-by-widget-secret-test', [], [
                'Authorization' => 'Bearer '.$secret,
            ])->assertOk();
        });
    }

    #[Test]
    public function it_decrypts_a_user_with_old_ids(): void
    {
        Storage::fake();

        $user = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        $oldUserId = 12;
        $oldGroupId = 14;

        Storage::put('snowflakes/users.csv', '
'.$oldUserId.','.$user->id.'
13,882042895140065280
356,882042915377582080',
        );

        Storage::put('snowflakes/groups.csv', '
13,882042895140065280
'.$oldGroupId.','.$user->defaultGroup->id.'
356,882042915377582080');

        $secret = Crypt::encryptString(implode('.', [
            tenant()->id,
            $oldGroupId,
            $oldUserId,
        ]));

        Route::post('initialize-tenancy-by-widget-secret-test', function () {
            return response('ok', 200);
        })
            ->middleware(InitializeTenancyByWidgetSecret::class)
            ->name('test-route');

        $this->postJson('initialize-tenancy-by-widget-secret-test', [], [
            'Authorization' => 'Bearer '.$secret,
        ])->assertOk();
    }
}
