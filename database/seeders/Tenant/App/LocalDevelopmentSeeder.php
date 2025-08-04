<?php

declare(strict_types=1);

namespace Database\Seeders\Tenant\App;

use App\Enums\AuState;
use App\Enums\CreditLicenseSource;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Actions\Agreement\ExecuteReferralHubAgreement;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Hash;

/**
 * This seeder is idempotent, and will create a user and group for each actor
 * in the nodifi platform. This includes users for nodifi standalone, the
 * AFX referral hub, the introducer portal, and the customer portal.
 *
 * We also create records that set up Asset Finance Exchange referral
 * agreements, terms, and Introducer Portal platform domains that
 * work for local development.
 *
 * Users (All passwords are set to 'secret'):
 *
 * admin@nodifi.com.au
 * nodifi-user@nodifi.com.au
 * nodifi-manager@nodifi.com.au
 * referral-hub-user@nodifi.com.au
 * referral-hub-manager@nodifi.com.au
 * referrer-manager@nodifi.com.au
 * referrer-user@nodifi.com.au
 * introducer-manager@nodifi.com.au
 * introducer-user@nodifi.com.au
 * customer-user@nodifi.com.au
 */
class LocalDevelopmentSeeder extends Seeder
{
    public function run(): void
    {
        if (! App::environment('local')) {
            return;
        }

        // Nodifi.
        $nodifiStandaloneGroup = $this->createGroupForNodifiStandalone();
        $this->createAdminForNodifiStandalone($nodifiStandaloneGroup);
        $this->createManagerForNodifiStandalone($nodifiStandaloneGroup);
        $this->createUserForNodifiStandalone($nodifiStandaloneGroup);

        // AFX Referral Hub.
        $referralHubGroup = $this->createReferralHubGroup();
        $referralHub = $this->createReferralHub($referralHubGroup);
        $this->createReferralHubManager($referralHubGroup);
        $this->createReferralHubUser($referralHubGroup);

        // AFX Referrer.
        $referrerGroup = $this->createReferrerGroup();
        $referrerManager = $this->createReferrerManager($referrerGroup);
        $this->createReferrerUser($referrerGroup);
        $this->createReferrerAgreement(
            user: $referrerManager,
            referralHub: $referralHub,
        );

        // Introducer Portal (This portal refers to the Standalone Nodifi group).
        $this->createIntroducerPortalDomain($nodifiStandaloneGroup);
        $introducerGroup = $this->createIntroducerGroup($nodifiStandaloneGroup);
        $this->createIntroducerManager($introducerGroup);
        $this->createIntroducerUser($introducerGroup);

        // Customer Portal.
        $this->createCustomerPortalDomain($nodifiStandaloneGroup);
        $this->createCustomerUser($nodifiStandaloneGroup);
    }

    /**
     * This group will contain users that access the platform when it is
     * embedded in MyCRM, NodifiCRM, or via our standalone portal (when
     * it is not embedded in any CRM). Administrators also access the
     * platform this way.
     */
    private function createGroupForNodifiStandalone(): Group
    {
        return Group::updateOrCreate(['slug' => 'nodifi'], [
            'name' => 'Nodifi',
            'platform' => Platform::Nodifi, // These users can only use the Nodifi platform.
            'crm' => null, // A NULL CRM means the user can access the platform from all CRMs, or without using a CRM at all.
            'nodificrm_id' => 123, // Some features are disabled when CRM IDs are not set, so we set them here for local development purposes.
            'mycrm_id' => 123, // Some features are disabled when CRM IDs are not set, so we set them here for local development purposes.
            'sms_from_name' => 'Ultimo', // SMS from names are whitelisted by SMSMagic, our SMS provider. We can use the `Ultimo` SMS name when testing this integration.
            'active' => 1,
            'address' => '123 Nodifi Road',
            'suburb' => 'Adelaide',
            'state' => AuState::SA,
            'abn' => '00000000001',
            'phone' => '0400 000 001',
            'email' => 'nodifi@nodifi.com.au',
            'account_name' => 'Nodifi', // Bank details must be provided to render some invoice documents.
            'bsb_number' => '000 001', // Bank details must be provided to render some invoice documents.
            'account_number' => '0000 0001', // Bank details must be provided to render some invoice documents.
        ]);
    }

    /**
     * Creates an administrator that we can use to access all areas of the
     * platform.
     */
    private function createAdminForNodifiStandalone(Group $group): User
    {
        $nodifiStandaloneAdministrator = User::updateOrCreate(['email' => 'admin@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group.
            'platform' => Platform::Nodifi,
            'active' => 1,
            'nodificrm_id' => 123, // Some features are disabled when CRM IDs are not set, so we set them here for local development purposes.
            'mycrm_id' => 8110061, // This is the ID of a test user 'Ultimo' in MyCRM.
            'username' => 'admin',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Administrator',
            'last_name' => 'Developer',
            'state' => AuState::SA,
            'is_invited_applicant' => 0,
            'phone' => '0400 000 002',
            'title' => 'Mx',
            'address' => '123 Administrator Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $nodifiStandaloneAdministrator->groups()->sync([
            $group->id,
        ]);

        $nodifiStandaloneAdministrator->userSetting()->updateOrCreate([], [
            'introducer' => 1, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 1, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 1, // B2B users represent brokers that use the platform.
        ]);

        $nodifiStandaloneAdministrator->roles()->sync([
            '1-1', // Admin.
            '5-1', // Registered user.
        ]);

        return $nodifiStandaloneAdministrator;
    }

    /**
     * Creates a manager for the standalone platform. These users can access
     * all users and applications within their group.
     */
    private function createManagerForNodifiStandalone(Group $group): User
    {
        $nodifiStandaloneManager = User::updateOrCreate(['email' => 'nodifi-manager@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group.
            'platform' => Platform::Nodifi,
            'active' => 1,
            'nodificrm_id' => 123, // Some features are disabled when CRM IDs are not set, so we set them here for local development purposes.
            'mycrm_id' => 8110061, // This is the ID of a test user 'Ultimo' in MyCRM.
            'username' => 'nodifi-manager',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Nodifi Manager',
            'last_name' => 'Developer',
            'state' => AuState::SA,
            'is_invited_applicant' => 0,
            'phone' => '0400 000 003',
            'title' => 'Mx',
            'address' => '123 Nodifi Manager Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $nodifiStandaloneManager->groups()->sync([
            $group->id,
        ]);

        $nodifiStandaloneManager->userSetting()->updateOrCreate([], [
            'introducer' => 1, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 1, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 1, // B2B users represent brokers that use the platform.
        ]);

        $nodifiStandaloneManager->roles()->sync([
            '4-1', // Group manager.
            '5-1', // Registered user.
        ]);

        return $nodifiStandaloneManager;
    }

    /**
     * Creates a standard user for the standalone Nodifi platform. These
     * users can access their own applications, and not much else.
     */
    private function createUserForNodifiStandalone(Group $group): User
    {
        $nodifiStandaloneUser = User::updateOrCreate(['email' => 'nodifi-user@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group.
            'platform' => Platform::Nodifi,
            'active' => 1,
            'nodificrm_id' => 123, // Some features are disabled when CRM IDs are not set, so we set them here for local development purposes.
            'mycrm_id' => 8110061, // This is the ID of a test user 'Ultimo' in MyCRM.
            'username' => 'nodifi-user',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Nodifi User',
            'last_name' => 'Developer',
            'state' => AuState::SA,
            'is_invited_applicant' => 0,
            'phone' => '0400 000 004',
            'title' => 'Mx',
            'address' => '123 Nodifi User Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $nodifiStandaloneUser->groups()->sync([
            $group->id,
        ]);

        $nodifiStandaloneUser->userSetting()->updateOrCreate([], [
            'introducer' => 1, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 1, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 1, // B2B users represent brokers that use the platform.
        ]);

        $nodifiStandaloneUser->roles()->sync([
            '5-1', // Registered user.
        ]);

        return $nodifiStandaloneUser;
    }

    /**
     * Creates a referral hub group, which is a group in nodifi that recieves
     * referrals from other groups, through the Asset Finance Exchange.
     */
    private function createReferralHubGroup(): Group
    {
        return Group::updateOrCreate(['slug' => 'referral-hub'], [
            'name' => 'Referral Hub',
            'platform' => Platform::Nodifi, // A referral hub is managed from Nodifi Standalone.
            'crm' => Crm::NodifiCRM, // A referral hub must use NodifiCRM.
            'nodificrm_id' => 123, // Some features are disabled when CRM IDs are not set, so we set them here for local development purposes.
            'mycrm_id' => 123, // Some features are disabled when CRM IDs are not set, so we set them here for local development purposes.
            'sms_from_name' => 'Ultimo', // SMS from names are whitelisted by SMSMagic, our SMS provider. We can use the `Ultimo` SMS name when testing this integration.
            'active' => 1,
            'address' => '123 Referral Hub Road',
            'suburb' => 'Adelaide',
            'state' => AuState::SA,
            'abn' => '00000000005',
            'phone' => '0400 000 005',
            'email' => 'referral-hub@nodifi.com.au',
            'account_name' => 'Referral Hub',
            'bsb_number' => '000 005',
            'account_number' => '0000 0005',
            'credit_license_source' => CreditLicenseSource::Other, // Avoids retreiving the credit license info from MyCRM.
        ]);
    }

    /**
     * Creates a user who manages, or "owns" a referral hub. They can do things
     * like access all applications referred to that referral hub, and modify
     * its branding.
     */
    private function createReferralHubManager(Group $group): User
    {
        $referralHubManager = User::updateOrCreate(['email' => 'referral-hub-manager@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group.
            'platform' => Platform::Nodifi, // A referral hub is managed from Nodifi Standalone.
            'active' => 1,
            'nodificrm_id' => 123, // Some features are disabled when CRM IDs are not set, so we set them here for local development purposes.
            'mycrm_id' => 8110061, // This is the ID of a test user 'Ultimo' in MyCRM.
            'username' => 'referral-hub-manager',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Referral Hub Manager',
            'last_name' => 'Developer',
            'preferred_name' => 'Referral Hub Manager',
            'state' => AuState::SA,
            'is_invited_applicant' => 0,
            'phone' => '0400 000 006',
            'title' => 'Mx',
            'address' => '123 Referral Hub Manager Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $referralHubManager->groups()->sync([
            $group->id,
        ]);

        $referralHubManager->userSetting()->updateOrCreate([], [
            'introducer' => 1, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 1, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 1, // B2B users represent brokers that use the platform.
            'can_execute_referral_hub_agreement' => 1, // Managers of a referral hub will need to be able to create "Agreements" with other groups that refer to them.
        ]);

        $referralHubManager->roles()->sync([
            '4-1', // Group manager.
            '5-1', // Registered user.
        ]);

        return $referralHubManager;
    }

    /**
     * Creates a standard user for a referral hub. They can access referred
     * applications that are assigned to them.
     */
    private function createReferralHubUser(Group $group): User
    {
        $referralHubUser = User::updateOrCreate(['email' => 'referral-hub-user@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group.
            'platform' => Platform::Nodifi, // A referral hub is managed from Nodifi Standalone.
            'active' => 1,
            'nodificrm_id' => 123, // Some features are disabled when CRM IDs are not set, so we set them here for local development purposes.
            'mycrm_id' => 8110061, // This is the ID of a test user 'Ultimo' in MyCRM.
            'username' => 'referral-hub-user',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Referral Hub User',
            'last_name' => 'Developer',
            'preferred_name' => 'Referral Hub User',
            'state' => AuState::SA,
            'is_invited_applicant' => 0,
            'phone' => '0400 000 007',
            'title' => 'Mx',
            'address' => '123 Referral Hub User Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $referralHubUser->groups()->sync([
            $group->id,
        ]);

        $referralHubUser->userSetting()->updateOrCreate([], [
            'introducer' => 1, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 1, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 1, // B2B users represent brokers that use the platform.
        ]);

        $referralHubUser->roles()->sync([
            '5-1', // Registered user.
        ]);

        return $referralHubUser;
    }

    /**
     * Creates a Referral Hub in the platform, that facilitates a group to
     * receive referrals from other groups via the Asset Finance Exchange.
     */
    private function createReferralHub(Group $group): ReferralHub
    {
        $referralHub = ReferralHub::updateOrCreate(['email' => 'referral-hub@nodifi.com.au'], [
            'group_id' => $group->id,
            'name' => 'Referral Hub',
            'priority' => null,
            'available' => true,
            'states' => [AuState::SA],
            'loan_types' => [
                ReferralHubLoanType::BusinessFunding,
                ReferralHubLoanType::CommercialAsset,
                ReferralHubLoanType::CommercialAssetCopilot,
                ReferralHubLoanType::ConsumerAsset,
                ReferralHubLoanType::NovatedLease,
                ReferralHubLoanType::PersonalLoan,
            ],
            'description' => 'A referral hub that can be used for local development.',
            'phone' => '0400 000 008',
            'supports_co_pilot' => true, // Allows this hub to accept "Co-pilot" applications.
        ]);

        // Create fees for each loan type on the hub.
        ReferralHubFee::updateOrCreate([
            'referral_hub_id' => $referralHub->id,
            'loan_type' => ReferralHubLoanType::BusinessFunding,
        ], [
            'fee_type' => ReferralHubFeeType::Percentage,
            'flat_fees' => null,
            'percentage_fees' => [
                new PercentageFeeData(10),
            ],
        ]);

        ReferralHubFee::updateOrCreate([
            'referral_hub_id' => $referralHub->id,
            'loan_type' => ReferralHubLoanType::CommercialAsset,
        ], [
            'fee_type' => ReferralHubFeeType::FlatFee,
            'flat_fees' => [
                new FlatFeeData(minimumNaf: Money::make(0), feePaid: Money::make(220), maximumNaf: Money::make(24000)),
                new FlatFeeData(minimumNaf: Money::make(24_001), feePaid: Money::make(330), maximumNaf: Money::make(49_000)),
                new FlatFeeData(minimumNaf: Money::make(49_001), feePaid: Money::make(440), maximumNaf: Money::make(99_000)),
                new FlatFeeData(minimumNaf: Money::make(99_001), feePaid: Money::make(440)),
            ],
            'percentage_fees' => null,
        ]);

        ReferralHubFee::updateOrCreate([
            'referral_hub_id' => $referralHub->id,
            'loan_type' => ReferralHubLoanType::CommercialAssetCopilot,
        ], [
            'fee_type' => ReferralHubFeeType::Percentage,
            'flat_fees' => null,
            'percentage_fees' => [
                new PercentageFeeData(20),
            ],
        ]);

        ReferralHubFee::updateOrCreate([
            'referral_hub_id' => $referralHub->id,
            'loan_type' => ReferralHubLoanType::ConsumerAsset,
        ], [
            'fee_type' => ReferralHubFeeType::FlatFee,
            'flat_fees' => [
                new FlatFeeData(minimumNaf: Money::make(0), feePaid: Money::make(220), maximumNaf: Money::make(24000)),
                new FlatFeeData(minimumNaf: Money::make(24_001), feePaid: Money::make(330), maximumNaf: Money::make(49_000)),
                new FlatFeeData(minimumNaf: Money::make(49_001), feePaid: Money::make(440), maximumNaf: Money::make(99_000)),
                new FlatFeeData(minimumNaf: Money::make(99_001), feePaid: Money::make(440)),
            ],
            'percentage_fees' => null,
        ]);

        ReferralHubFee::updateOrCreate([
            'referral_hub_id' => $referralHub->id,
            'loan_type' => ReferralHubLoanType::NovatedLease,
        ], [
            'fee_type' => ReferralHubFeeType::Percentage,
            'flat_fees' => null,
            'percentage_fees' => [
                new PercentageFeeData(30),
            ],
        ]);

        ReferralHubFee::updateOrCreate([
            'referral_hub_id' => $referralHub->id,
            'loan_type' => ReferralHubLoanType::PersonalLoan,
        ], [
            'fee_type' => ReferralHubFeeType::FlatFee,
            'flat_fees' => [
                new FlatFeeData(minimumNaf: Money::make(0), feePaid: Money::make(220), maximumNaf: Money::make(24000)),
                new FlatFeeData(minimumNaf: Money::make(24_001), feePaid: Money::make(330), maximumNaf: Money::make(49_000)),
                new FlatFeeData(minimumNaf: Money::make(49_001), feePaid: Money::make(440), maximumNaf: Money::make(99_000)),
                new FlatFeeData(minimumNaf: Money::make(99_001), feePaid: Money::make(440)),
            ],
            'percentage_fees' => null,
        ]);

        return $referralHub;
    }

    /**
     * Creates a group that refers to a referral hub via the Asset Finance
     * Exchange.
     */
    private function createReferrerGroup(): Group
    {
        return Group::updateOrCreate(['slug' => 'referrer'], [
            'name' => 'Referrer',
            'platform' => Platform::Afx, // A referrer can only use AFX.
            'crm' => null, // Referrers do not use one of our CRMs.
            'nodificrm_id' => null, // Referrers do not use one of our CRMs.
            'mycrm_id' => null, // Referrers do not use one of our CRMs.
            'sms_from_name' => 'Ultimo',
            'active' => 1,
            'address' => '123 Referrer Road',
            'suburb' => 'Adelaide',
            'state' => AuState::SA,
            'abn' => '00000000009',
            'phone' => '0400 000 009',
            'email' => 'referrer@nodifi.com.au',
            'account_name' => 'Referrer',
            'bsb_number' => '000 009',
            'account_number' => '0000 0009',
            'settings->canSubmitCoPilot' => true, // Allows this referrer to refer "Co-pilot" applications.
        ]);
    }

    /**
     * Creates a referrer group manager. These users can access all referrals
     * referred by that group.
     */
    private function createReferrerManager(Group $group): User
    {
        $referrerManager = User::updateOrCreate(['email' => 'referrer-manager@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group.
            'platform' => Platform::Afx, // A referrer can only use the AFX.
            'active' => 1,
            'nodificrm_id' => null,
            'mycrm_id' => null,
            'username' => 'referrer-manager',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Referrer Manager',
            'last_name' => 'Developer',
            'state' => AuState::SA,
            'is_invited_applicant' => 0,
            'phone' => '0400 000 010',
            'title' => 'Mx',
            'address' => '123 Referrer Manager Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $referrerManager->groups()->sync([
            $group->id,
        ]);

        $referrerManager->userSetting()->updateOrCreate([], [
            'introducer' => 1, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 1, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 1, // B2B users represent brokers that use the platform.
            'can_execute_referral_hub_agreement' => 1, // Managers of a referrer group will need to be able to create "Agreements" with referral hubs in order to refer deals to them.
        ]);

        $referrerManager->roles()->sync([
            '4-1', // Group manager.
            '5-1', // Registered user.
        ]);

        return $referrerManager;
    }

    private function createReferrerUser(Group $group): User
    {
        $referrerUser = User::updateOrCreate(['email' => 'referrer-user@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group.
            'platform' => Platform::Afx, // A referrer can only use the AFX.
            'active' => 1,
            'nodificrm_id' => null,
            'mycrm_id' => null,
            'username' => 'referrer-user',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Referrer User',
            'last_name' => 'Developer',
            'state' => AuState::SA,
            'is_invited_applicant' => 0,
            'phone' => '0400 000 011',
            'title' => 'Mx',
            'address' => '123 Referrer User Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $referrerUser->groups()->sync([
            $group->id,
        ]);

        $referrerUser->userSetting()->updateOrCreate([], [
            'introducer' => 1, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 1, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 1, // B2B users represent brokers that use the platform.
        ]);

        $referrerUser->roles()->sync([
            '5-1', // Registered user.
        ]);

        return $referrerUser;
    }

    /**
     * Creates and agreement between the user's group, and the referral hub
     * they want to refer to.
     */
    private function createReferrerAgreement(User $user, ReferralHub $referralHub): ReferralHubAgreement
    {
        return app(ExecuteReferralHubAgreement::class)->__invoke(
            user: $user,
            referralHub: $referralHub,
        );
    }

    /**
     * Creates a record that tells our platform to host an introducer portal
     * on the specified domain.
     */
    private function createIntroducerPortalDomain(Group $group): PlatformDomain
    {
        return PlatformDomain::updateOrCreate(['domain' => 'pilot.introducer.test'], [
            'platform_id' => Platform::IntroducerPortal->id(),
            'group_id' => $group->id,
        ]);
    }

    /**
     * Creates a group that refers deals to another group through the
     * Introducer Portal.
     */
    private function createIntroducerGroup(Group $group): Group
    {
        return Group::updateOrCreate(['slug' => 'introducer'], [
            'destination_group_id' => $group->id, // We are sending referrals to the Nodifi Standalone group.
            'name' => 'Introducer',
            'platform' => Platform::IntroducerPortal, // An introducer can only use the introducer portal.
            'crm' => null,  // An introducer can only use the introducer portal.
            'nodificrm_id' => null,  // An introducer can only use the introducer portal.
            'mycrm_id' => null, // An introducer can only use the introducer portal.
            'sms_from_name' => 'Ultimo',
            'active' => 1,
            'address' => '123 Introducer Road',
            'suburb' => 'Adelaide',
            'state' => AuState::SA,
            'abn' => '00000000011',
            'phone' => '0400 000 011',
            'email' => 'introducer@nodifi.com.au',
            'account_name' => 'Introducer',
            'bsb_number' => '000 011',
            'account_number' => '0000 0011',
            'settings->canSubmitCoPilot' => true,
        ]);
    }

    /**
     * Creates a manager (or "support") user for an introducer portal group.
     * This user can access all referrals referred by the group.
     */
    private function createIntroducerManager(Group $group): User
    {
        $introducerManager = User::updateOrCreate(['email' => 'introducer-manager@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group.
            'platform' => Platform::IntroducerPortal, // An introducer can only use the introducer portal.
            'active' => 1,
            'nodificrm_id' => null, // An introducer can only use the introducer portal.
            'mycrm_id' => null, // An introducer can only use the introducer portal.
            'username' => 'introducer-manager',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Introducer Manager',
            'last_name' => 'Developer',
            'preferred_name' => 'Introducer Manager',
            'state' => AuState::SA,
            'is_invited_applicant' => 0,
            'phone' => '0400 000 012',
            'title' => 'Mx',
            'address' => '123 Introducer Manager Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $introducerManager->groups()->sync([
            $group->id,
        ]);

        $introducerManager->userSetting()->updateOrCreate([], [
            'introducer' => 1, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 1, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 1, // B2B users represent brokers that use the platform.
        ]);

        $introducerManager->roles()->sync([
            '5-1', // Registered user.
            '4-1', // Group manager.
        ]);

        return $introducerManager;
    }

    private function createIntroducerUser(Group $group): User
    {
        $introducerUser = User::updateOrCreate(['email' => 'introducer-user@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group.
            'platform' => Platform::IntroducerPortal, // An introducer can only use the introducer portal.
            'active' => 1,
            'nodificrm_id' => null, // An introducer can only use the introducer portal.
            'mycrm_id' => null, // An introducer can only use the introducer portal.
            'username' => 'introducer-user',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Introducer User',
            'last_name' => 'Developer',
            'preferred_name' => 'Introducer User',
            'state' => AuState::SA,
            'is_invited_applicant' => 0,
            'phone' => '0400 000 013',
            'title' => 'Mx',
            'address' => '123 Introducer User Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $introducerUser->groups()->sync([
            $group->id,
        ]);

        $introducerUser->userSetting()->updateOrCreate([], [
            'introducer' => 1, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 1, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 1, // B2B users represent brokers that use the platform.
        ]);

        $introducerUser->roles()->sync([
            '5-1', // Registered user.
        ]);

        return $introducerUser;
    }

    /**
     * Creates a record that tells our platform to host an customer portal
     * on the specified domain.
     */
    private function createCustomerPortalDomain(Group $group): PlatformDomain
    {
        return PlatformDomain::updateOrCreate(['domain' => 'portal.customer.test'], [
            'platform_id' => Platform::CustomerPortal->id(),
            'group_id' => $group->id,
        ]);
    }

    private function createCustomerUser(Group $group): User
    {
        $customerUser = User::updateOrCreate(['email' => 'customer-user@nodifi.com.au'], [
            'default_group_id' => $group->id, // Add the user to this group. (Must be same as platform domain group)
            'platform' => Platform::CustomerPortal, // A customer can only use the customer portal.
            'active' => 1,
            'nodificrm_id' => null, // A customer can only use the customer portal.
            'mycrm_id' => null, // A customer can only use the customer portal.
            'username' => 'customer-user',
            'remember_token' => 'yes',
            'email_verified_at' => Date::now(),
            'password' => Hash::make('secret'),
            'first_name' => 'Customer',
            'last_name' => 'Developer',
            'preferred_name' => 'Customer User',
            'state' => AuState::SA,
            'is_invited_applicant' => 1,
            'phone' => '0400 000 014',
            'title' => 'Mx',
            'address' => '123 Customer User Road',
        ]);

        // Add the user to the group via the many-to-many relationship, as
        // this is often used for permission checks.
        $customerUser->groups()->sync([
            $group->id,
        ]);

        $customerUser->userSetting()->updateOrCreate([], [
            'introducer' => 0, // An observer sets the appropriate settings based on these two fields.
            'introducer_support' => 0, // An observer sets the appropriate settings based on these two fields.
            'b2b' => 0, // For B2C users this must be set to false.
        ]);

        $customerUser->roles()->sync([
            '5-1', // Registered user.
        ]);

        return $customerUser;
    }
}
