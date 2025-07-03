<?php

declare(strict_types=1);

namespace Tests\Feature\Middleware;

use App\Enums\NotificationType;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Tests\TenantedTestCase;

#[Group('Inertia')]
class HandleInertiaRequestsTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    #[Test]
    public function it_should_contain_user_and_tenant_data(): void
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.home'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->has(
                        'tenant',
                        fn (Assert $tenant) => $tenant
                            ->has('id')
                            ->has('name')
                            ->has('subdomain')
                            ->has('nodifiCloudUrl')
                            ->has('nodifiDataUrl')
                            ->has('features')
                            ->has(
                                'theme',
                                fn (Assert $theme) => $theme
                                    ->has('logo')
                                    ->has('primaryColour')
                                    ->has('secondaryColour')
                                    ->has('tertiaryColour')
                                    ->has('sidebarColour')
                                    ->has('sidebarTextColour')
                            )
                    )
                    ->has(
                        'user',
                        fn (Assert $user) => $user
                            ->where('id', '1')
                            ->where('name', 'testing.admin')
                            ->where('firstName', null)
                            ->where('lastName', null)
                            ->where('username', 'testing.admin')
                            ->where('email', 'testing.admin@nodifi.com.au')
                            ->where('phone', '')
                            ->where('groups.0.id', '1')
                            ->where('defaultGroup.id', '1')
                            ->has('features')
                            ->where('userSettings', [
                                'assetBroker' => false,
                                'assister' => false,
                                'attachToUsersOnApplicationsCreated' => false,
                                'attachToUsersOnApplicationsUpdated' => false,
                                'b2b' => true,
                                'bid' => false,
                                'canSelectAppCommercialAsset' => false,
                                'canSelectAppCommercialFunding' => false,
                                'canSelectAppConsumerAsset' => false,
                                'canSelectAppConsumerPersonal' => false,
                                'canSelectAppInspector' => false,
                                'canSelectAppOwnerOthers' => false,
                                'canSelectAppOwnerOwn' => false,
                                'canSelectApplication' => false,
                                'canSelectCreditPapers' => false,
                                'canSelectIntegrations' => false,
                                'canSelectQuote' => false,
                                'canSelectScenario' => false,
                                'canSelectTnf' => false,
                                'canSubmitAppOthers' => false,
                                'canSubmitAppOwn' => false,
                                'canViewGroups' => true,
                                'canExecuteReferralHubAgreement' => false,
                                'lockedDiscount' => null,
                                'lockedRate' => null,
                                'internal' => true,
                            ])
                    )
                    ->where('notification', null)
            );
    }

    #[Test]
    public function it_should_contain_notification_data_on_redirect(): void
    {
        Route::get('/redirect-with-notification', fn () => redirect(route('inertia.home'))->withNotification(NotificationType::Warning, 'Foo', 'Bar'))
            ->middleware(['universal', InitializeTenancyByDomain::class]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->get('/redirect-with-notification')
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->has(
                        'notification',
                        fn (Assert $notification) => $notification
                            ->where('type', NotificationType::Warning->value)
                            ->where('title', 'Foo')
                            ->where('message', 'Bar')
                    )
            );
    }

    #[Test]
    public function it_should_provide_empty_user_when_unauthenticated(): void
    {
        $this
            ->get(route('login'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->has(
                        'tenant',
                        fn (Assert $tenant) => $tenant
                            ->has('id')
                            ->has('name')
                            ->has('subdomain')
                            ->has('nodifiCloudUrl')
                            ->has('nodifiDataUrl')
                            ->has('features')
                            ->has(
                                'theme',
                                fn (Assert $theme) => $theme
                                    ->has('logo')
                                    ->has('primaryColour')
                                    ->has('secondaryColour')
                                    ->has('tertiaryColour')
                                    ->has('sidebarColour')
                                    ->has('sidebarTextColour')
                            )
                    )
                    ->has(
                        'user',
                        fn (Assert $user) => $user
                            ->where('id', null)
                            ->where('name', null)
                            ->where('firstName', null)
                            ->where('lastName', null)
                            ->where('username', null)
                            ->where('email', null)
                            ->where('phone', null)
                            ->where('groups', [])
                            ->has('features')
                            ->where('defaultGroup', [
                                'id' => null,
                                'name' => null,
                                'slug' => null,
                                'groupType' => null,
                                'hasIntroducerPlatform' => null,
                                'canOwnApplications' => null,
                                'parentId' => null,
                                'organisationId' => null,
                                'primaryColour' => null,
                                'secondaryColour' => null,
                                'tertiaryColour' => null,
                                'sidebarColour' => null,
                                'sidebarTextColour' => null,
                                'logoUrl' => null,
                                'topSixLenders' => [],
                                'widget' => [
                                    'originationFee' => null,
                                    'customerDiscountRate' => null,
                                    'target' => null,
                                ],
                                'crm' => null,
                                'isHubOwner' => null,
                                'canUseEquifax' => null,
                                'canSubmitCoPilot' => null,
                                'showBrokerAcknowledgement' => null,
                                'accountName' => '',
                                'bsbNumber' => '',
                                'accountNumber' => '',
                            ])
                            ->where('userSettings', [
                                'assetBroker' => null,
                                'assister' => null,
                                'attachToUsersOnApplicationsCreated' => null,
                                'attachToUsersOnApplicationsUpdated' => null,
                                'b2b' => null,
                                'bid' => null,
                                'canSelectAppCommercialAsset' => null,
                                'canSelectAppCommercialFunding' => null,
                                'canSelectAppConsumerAsset' => null,
                                'canSelectAppConsumerPersonal' => null,
                                'canSelectAppInspector' => null,
                                'canSelectAppOwnerOthers' => null,
                                'canSelectAppOwnerOwn' => null,
                                'canSelectApplication' => null,
                                'canSelectCreditPapers' => null,
                                'canSelectIntegrations' => null,
                                'canSelectQuote' => null,
                                'canSelectScenario' => null,
                                'canSelectTnf' => null,
                                'canSubmitAppOthers' => null,
                                'canSubmitAppOwn' => null,
                                'canViewGroups' => null,
                                'canExecuteReferralHubAgreement' => null,
                                'lockedDiscount' => null,
                                'lockedRate' => null,
                                'internal' => null,
                            ])
                    )
                    ->where('notification', null)
            );
    }
}
