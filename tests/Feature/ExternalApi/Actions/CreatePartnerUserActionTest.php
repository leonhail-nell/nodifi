<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Enums\Platform;
use App\ExternalApi\Actions\CreatePartnerUserAction;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use App\Notifications\AccountCreatedNotification;
use App\User;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;

uses(TenantedTestCase::class)
    ->group('ExternalApi', 'ExternalApi-Partners');

describe(CreatePartnerUserAction::class, function () {
    it('does not create token or send notification when validation fails', function () {
        Notification::fake();
        Event::fake([PasswordResetLinkSent::class]);

        $destinationGroup = Group::factory()->canOwnApplications()->nodifiCrm()->create();
        $partner = Group::factory()->for($destinationGroup, 'destinationGroup')->create([
            'platform' => Platform::IntroducerPortal,
            'crm' => Crm::NodifiCRM,
        ]);

        // Create existing user with same external ID
        $partner->users()->save(
            User::factory()->introducer()->active()->make()->forceFill([
                'default_group_id' => $partner->id,
                'nodificrm_id' => 'duplicate-external-id',
            ])
        );

        expect(fn () => app(CreatePartnerUserAction::class)->__invoke(
            partner: $partner,
            externalId: 'duplicate-external-id',
            firstName: 'John',
            lastName: 'Doe',
            email: 'john.doe@example.com',
            mobile: null,
        ))->toThrow(ValidationException::class);

        // Verify no token was created
        assertDatabaseCount('password_resets', 0);

        // Verify no notification was sent
        Notification::assertNothingSent();
        Event::assertNotDispatched(PasswordResetLinkSent::class);
    });

    it('creates password reset token and sends notification when user is created', function () {
        Notification::fake();
        Event::fake([PasswordResetLinkSent::class]);

        $destinationGroup = Group::factory()->canOwnApplications()->nodifiCrm()->create([
            'slug' => 'test-introducer',
        ]);

        $partner = Group::factory()->for($destinationGroup, 'destinationGroup')->create([
            'platform' => Platform::IntroducerPortal,
        ]);

        $user = app(CreatePartnerUserAction::class)->__invoke(
            partner: $partner,
            externalId: 'new-external-id',
            firstName: 'John',
            lastName: 'Doe',
            email: 'john.doe@example.com',
            mobile: '0498765432',
        );

        // Verify user was created with null password (cannot login)
        assertDatabaseHas('users', [
            'default_group_id' => $partner->id,
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '0498765432',
            'mycrm_id' => null,
            'nodificrm_id' => 'new-external-id',
        ]);

        // Verify userSetting was created with b2b and introducer contact details
        expect($user->userSetting)
            ->not->toBeNull()
            ->b2b->toBe(1)
            ->introducer_email->toBe('john.doe@example.com')
            ->introducer_phone->value()->toBe('0498765432')
            ->introducer->toBeOne();

        // Verify password reset token was created
        assertDatabaseHas('password_resets', [
            'email' => 'john.doe@example.com',
        ]);

        // Verify AccountCreatedNotification was sent (appropriate for new introducer users)
        Notification::assertSentToTimes($user, AccountCreatedNotification::class, 1);

        // Verify event was dispatched
        Event::assertDispatched(function (PasswordResetLinkSent $event) use ($user) {
            expect($event)->user->is($user)->toBeTrue();

            return true;
        });
    });

    it('sets the external id based on the destination group crm', function (Crm $crm, string $key) {
        Notification::fake();
        Event::fake([PasswordResetLinkSent::class]);

        $destinationGroup = Group::factory()->canOwnApplications()->create([
            'crm' => $crm,
        ]);

        PlatformDomain::factory()->introducer()->for($destinationGroup)->create([
            'domain' => 'test-introducer.test',
        ]);

        $partner = Group::factory()->for($destinationGroup, 'destinationGroup')->create([
            'platform' => Platform::IntroducerPortal,
        ]);

        $user = app(CreatePartnerUserAction::class)->__invoke(
            partner: $partner,
            externalId: 'default_external_id',
            firstName: 'John',
            lastName: 'Doe',
            email: 'john.doe@example.com',
            mobile: '0498765432',
        );

        // Verify user was created with null password (cannot login)
        assertDatabaseHas('users', [
            'default_group_id' => $partner->id,
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '0498765432',
            $key => 'default_external_id',
        ]);

        // Verify userSetting was created with b2b and introducer contact details
        expect($user->userSetting)
            ->not->toBeNull()
            ->b2b->toBe(1)
            ->introducer_email->toBe('john.doe@example.com')
            ->introducer_phone->value()->toBe('0498765432')
            ->introducer->toBeOne();
    })->with([
        [
            Crm::MyCRM,
            'mycrm_id',
        ],
        [
            Crm::NodifiCRM,
            'nodificrm_id',
        ],
    ]);
});
