<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Enums\Crm;
use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Models\Application\ReferralHubFee;
use App\Models\Crm\Organisation;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\Nodifi\Enum\Kinds;
use App\NodifiCRM\Jobs\SyncIntroducer as NodifiCRMSyncIntroducer;
use App\PositiveSalaryPackaging\Jobs\SyncIntroducer as PSPSyncIntroducer;
use App\ReferralHubs\Actions\Agreement\ExecuteReferralHubAgreement;
use App\ReferralHubs\Mail\NewReferralAgreementAcceptedMailable;
use App\User;
use App\Values\AustralianPhoneNumber;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Queue;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
    ]);

    Mail::fake();

    $group = Group::factory()->withBrokerDetails()->create([
        'enterprise_id' => 'loanmarket',
    ]);

    $group->users()->saveMany([
        $this->user = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $group->id,
        ]),
    ]);

    $this->hub = ReferralHub::factory()
        ->has(ReferralHubFee::factory()->businessFunding()->percentage()->withPercentageFees(), 'fees')
        ->has(ReferralHubFee::factory()->commercialAsset()->flatFee()->withFlatFees(), 'fees')
        ->for(Group::factory()->mycrm()->withGroupAppManager()->withBrokerDetails()->create())
        ->open()
        ->create([
            'enterprise_ids' => ['loanmarket'],
        ]);

    $this->hub->group->users()->saveMany([
        ...$this->principals = User::factory()->times(2)->referralAgreementExecutor()->create([
            'mycrm_id' => '123456',
            'default_group_id' => $this->hub->group->id,
        ]),
    ]);

    $this->hub->group->groupAppManagers()->first()->update([
        'active' => 1,
        'enterprise_receives_notifications' => true,
    ]);
});

describe(ExecuteReferralHubAgreement::class, function () {
    it('fails authorization when not able to execute agreements', function () {
        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke(User::factory()->create(), $this->hub));
    })->throws(AuthorizationException::class);

    it('throws if no default group', function () {
        app(ExecuteReferralHubAgreement::class)->__invoke(
            User::factory()->referralAgreementExecutor()->create([
                'default_group_id' => null,
            ]),
            $this->hub,
        );
    })->throws(UserException::class);

    it('throws if an active agreement already exists', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        $this->hub->agreements()->create([
            'group_id' => $this->user->defaultGroup->id,
            'referral_hub_agreement_terms_id' => ReferralHubAgreementTerms::mostRecent()->firstOrFail()->id,
            'created_by_id' => $this->user->id,
            'executed_by_id' => $this->user->id,
            'executed_at' => Date::now(),
        ]);

        app(ExecuteReferralHubAgreement::class)->__invoke(
            $this->user,
            $this->hub,
        );
    })->throws(RuntimeException::class, 'An active referral hub agreement already exists between these two parties');

    it('will create and execute the agreement', function () {
        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Mail::assertQueuedCount(2);
        Mail::assertQueued(NewReferralAgreementAcceptedMailable::class);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will create agreement fees', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        $referralHubAgreement = app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub);

        expect($referralHubAgreement->fees)->toHaveCount(2);

        Mail::assertQueuedCount(2);
        Mail::assertQueued(NewReferralAgreementAcceptedMailable::class);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will allow the user to execute an existing pending agreement', function () {
        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        $agreement = $this->hub->agreements()->create([
            'group_id' => $this->user->defaultGroup->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'created_by_id' => $this->user->id,
            'rendered_terms' => 'some terms',
        ]);

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->id->toBe($agreement->id)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Mail::assertQueuedCount(2);
        Mail::assertQueued(NewReferralAgreementAcceptedMailable::class);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will create a new one if existing agreement terminate', function () {
        $terms = ReferralHubAgreementTerms::factory()
            ->available()
            ->create();

        $agreement = $this->hub->agreements()->create([
            'group_id' => $this->user->defaultGroup->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'created_by_id' => $this->user->id,
            'executed_by_id' => $this->user->id,
            'executed_at' => Date::now(),
            'terminated_by_id' => $this->user->id,
            'terminated_at' => Date::now(),
        ]);

        expect(app(ExecuteReferralHubAgreement::class)->__invoke(
            $this->user,
            $this->hub,
        ))->toBeInstanceOf(ReferralHubAgreement::class)
            ->id->not->toBe($agreement->id)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Mail::assertQueuedCount(2);
        Mail::assertQueued(NewReferralAgreementAcceptedMailable::class);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will not create agreement fees if referral hub has no fees', function () {
        ReferralHubAgreementTerms::factory()->available()->create();
        $this->hub->fees()->delete();

        $referralHubAgreement = app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub);

        expect($referralHubAgreement->fees)->toBeEmpty();

        Mail::assertQueuedCount(2);
        Mail::assertQueued(NewReferralAgreementAcceptedMailable::class);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will save a copy of the agreement', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->rendered_terms->not->toBeNull();

        Mail::assertQueuedCount(2);
        Mail::assertQueued(NewReferralAgreementAcceptedMailable::class);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will dispatch multiple emails to the appropriate hub representatives', function () {
        $this->hub->group->users()->save(
            $notSentToMe = User::factory()->create([
                'default_group_id' => $this->hub->group->id,
            ])
        );

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Mail::assertQueuedCount(2);

        $index = 0;
        Mail::assertQueued(
            NewReferralAgreementAcceptedMailable::class,
            function (NewReferralAgreementAcceptedMailable $mailable) use (&$index) {
                $principal = $this->principals->get($index++);

                expect($mailable)
                    ->referralHub->id->toBe($this->hub->id)
                    ->hasSubject('New Referral Agreement Accepted | Asset Finance Exchange')
                    ->and($mailable)->assertSeeInHtml("Hi {$principal->first_name},")
                    ->and($mailable)->assertSeeInHtml('To see the full details of the agreement, please view within NodifiCRM.');

                return $mailable->hasTo($principal->email, $principal->name);
            });

        Mail::assertNotQueued(
            NewReferralAgreementAcceptedMailable::class,
            function (NewReferralAgreementAcceptedMailable $mailable) use ($notSentToMe) {
                return $mailable->hasTo($notSentToMe->email, $notSentToMe->name);
            }
        );
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will have the agreement group information in the mailable', function () {
        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        $this->user->defaultGroup->forceFill([
            'name' => 'Test Group',
            'email' => 'fake@email.com',
            'phone' => '0411111111',
        ])->save();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Mail::assertQueuedCount(2);

        $index = 0;
        Mail::assertQueued(
            NewReferralAgreementAcceptedMailable::class,
            function (NewReferralAgreementAcceptedMailable $mailable) use (&$index) {
                $principal = $this->principals->get($index++);

                expect($mailable)
                    ->referralHub->id->toBe($this->hub->id)
                    ->hasSubject('New Referral Agreement Accepted | Asset Finance Exchange')
                    ->and($mailable)->assertSeeInHtml("Hi {$principal->first_name},")
                    ->and($mailable)->assertSeeInHtml('To see the full details of the agreement, please view within NodifiCRM.')
                    ->and($mailable)->assertSeeInHtml($this->user->defaultGroup->name)
                    ->and($mailable)->assertSeeInHtml($this->user->defaultGroup->email)
                    ->and($mailable)->assertSeeInHtml(AustralianPhoneNumber::make($this->user->defaultGroup->phone)->formatted());

                return $mailable->hasTo($principal->email, $principal->name);
            });
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will use specific terms if they are available', function () {
        // Default terms
        ReferralHubAgreementTerms::factory()->available()->create();

        // Referral Hub specific terms
        ReferralHubAgreementTerms::factory()->available()->forHub($this->hub)->create([
            'content' => 'Hub specific terms',
        ]);

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->rendered_terms->toBe('Hub specific terms');
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will use default terms if no specific terms are available', function () {
        // Default terms
        ReferralHubAgreementTerms::factory()->available()->create([
            'content' => 'Default terms',
        ]);

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->rendered_terms->toBe('Default terms');
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will not dispatch the mailable if a first time agreement for a default hub', function () {
        $this->hub->update([
            'automatically_create_default_agreement' => true,
        ]);

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Mail::assertNotQueued(NewReferralAgreementAcceptedMailable::class);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will not dispatch the mailable if a first time agreement for a enterprise only hub', function () {
        $this->hub->update([
            'only_enterprise_accessible' => true,
        ]);

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Mail::assertNotQueued(NewReferralAgreementAcceptedMailable::class);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will not dispatch the mailable if has default agreement and notification is disabled', function () {
        $this->hub->update([
            'automatically_create_default_agreement' => true,
            'enterprise_receives_notifications' => false,
        ]);

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Mail::assertNotQueued(NewReferralAgreementAcceptedMailable::class);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will dispatch the mailable if a not a first time agreement for a default hub', function () {
        $this->hub->update([
            'automatically_create_default_agreement' => true,
        ]);

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        $this->hub->agreements()->create([
            'group_id' => $this->user->defaultGroup->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'created_by_id' => $this->user->id,
            'executed_by_id' => $this->user->id,
            'executed_at' => Date::now(),
            'terminated_by_id' => $this->user->id,
            'terminated_at' => Date::now(),
        ]);

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Mail::assertQueuedCount(2);
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will not send any mailables if no executor for a hub group', function () {
        $this->principals->each->delete();

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        $this->hub->agreements()->create([
            'group_id' => $this->user->defaultGroup->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'created_by_id' => $this->user->id,
            'executed_by_id' => $this->user->id,
            'executed_at' => Date::now(),
            'terminated_by_id' => $this->user->id,
            'terminated_at' => Date::now(),
        ]);

        expect(fn () => app(ExecuteReferralHubAgreement::class)->__invoke($this->user, $this->hub))
            ->toThrow(RuntimeException::class);

        Mail::assertQueuedCount(0);
    });

    it('will trigger a PSP introducer sync when hub group uses PSP CRM', function () {
        Queue::fake();

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        $this->hub->group->forceFill([
            'crm' => Crm::PSP->value,
        ]);
        $this->hub->group->save();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Queue::assertPushed(PSPSyncIntroducer::class, function (PSPSyncIntroducer $job) {
            return $job->introducer->is($this->user);
        });
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will trigger a NodifiCRM introducer sync when hub group uses NodifiCRM', function () {
        Queue::fake();

        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        $this->hub->group->forceFill([
            'crm' => Crm::NodifiCRM->value,
        ]);
        $this->hub->group->save();

        expect(app(ExecuteReferralHubAgreement::class)
            ->__invoke($this->user, $this->hub)
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->created_by_id->toBe($this->user->id)
            ->executed_by_id->toBe($this->user->id)
            ->executed_at->toBeInstanceOf(CarbonInterface::class);

        Queue::assertPushed(NodifiCRMSyncIntroducer::class, function (NodifiCRMSyncIntroducer $job) {
            return $job->introducer->is($this->user) && $job->owner->is($this->hub->group->groupAppManagers()->first());
        });
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will generate a pdf of the agreement', function () {
        // Need some terms
        ReferralHubAgreementTerms::factory()->available()->create();

        $agreement = app(ExecuteReferralHubAgreement::class)->__invoke($this->user, $this->hub)->refresh();

        expect($agreement->document_path)->not->toBeNull();
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will not generate a pdf if one already exists', function () {
        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        // Create the pending agreement
        $this->hub->agreements()->create([
            'group_id' => $this->user->defaultGroup->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'created_by_id' => $this->user->id,
            'document_path' => 'test.pdf',
        ]);

        $agreement = app(ExecuteReferralHubAgreement::class)->__invoke($this->user, $this->hub)->refresh();

        expect($agreement->document_path)->toBe('test.pdf');
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will attach the pdf document version of the agreement to the email', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        app(ExecuteReferralHubAgreement::class)->__invoke($this->user, $this->hub);

        Mail::assertQueued(NewReferralAgreementAcceptedMailable::class, function (NewReferralAgreementAcceptedMailable $mailable) {
            expect($mailable->attachments())->not->toBeEmpty();

            return true;
        });
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );
});

it('creates an organisation for the referring group in the broker group', function () {
    ReferralHubAgreementTerms::factory()->available()->create();

    $referralHub = ReferralHub::factory()
        ->has(ReferralHubFee::factory()->businessFunding()->percentage()->withPercentageFees(), 'fees')
        ->has(ReferralHubFee::factory()->commercialAsset()->flatFee()->withFlatFees(), 'fees')
        ->for($brokerGroup = Group::factory()->newcrm()->withGroupAppManager()->withBrokerDetails()->create())
        ->open()
        ->create();

    $introducerGroup = Group::factory()->withBrokerDetails()->afx()->create([
        'phone' => '0400000000',
        'account_name' => 'Bank Account',
        'bsb_number' => '123456',
        'account_number' => '123456789',
    ]);

    $introducerGroup->users()->save($introducerUser = User::factory()->referralAgreementExecutor()->create([
        'default_group_id' => $introducerGroup->id,
        'phone' => '0400000001',
    ]));

    $brokerGroup->users()->save(User::factory()->referralAgreementExecutor()->create([
        'mycrm_id' => '123456',
        'default_group_id' => $brokerGroup->id,
    ]));

    $brokerGroup->groupAppManagers()->first()->update([
        'active' => 1,
    ]);

    app(ExecuteReferralHubAgreement::class)->__invoke(
        user: $introducerUser,
        referralHub: $referralHub,
    );

    expect($brokerGroup->organisations)
        ->toHaveCount(1)
        ->get(0)->id->not->toBeNull()
        ->get(0)->kind_id->toBe(Kinds\Business::company()->value)
        ->get(0)->abn->toBe($introducerGroup->abn)
        ->get(0)->legal_name->toBe($introducerGroup->legal_name)
        ->get(0)->business_name->toBe($introducerGroup->name)
        ->get(0)->phone->value()->toBe($introducerGroup->phone)
        ->get(0)->introducer_agreement_type->toBe(IntroducerAgreementType::AFX)
        ->get(0)->introducer_primary_email->toBe($introducerGroup->email)
        ->get(0)->introducer_secondary_email->toBe($introducerUser->email)
        ->get(0)->introducer_bank_account_name->toBe($introducerGroup->account_name)
        ->get(0)->introducer_bank_account_bsb->toBe($introducerGroup->bsb_number)
        ->get(0)->introducer_bank_account_number->toBe($introducerGroup->account_number);

    expect($introducerGroup->introducerOrganisations)
        ->toHaveCount(1)
        ->get(0)->id->not->toBeNull()
        ->get(0)->kind_id->toBe(Kinds\Business::company()->value)
        ->get(0)->abn->toBe($introducerGroup->abn)
        ->get(0)->legal_name->toBe($introducerGroup->legal_name)
        ->get(0)->business_name->toBe($introducerGroup->name)
        ->get(0)->phone->value()->toBe($introducerGroup->phone)
        ->get(0)->introducer_agreement_type->toBe(IntroducerAgreementType::AFX)
        ->get(0)->introducer_primary_email->toBe($introducerGroup->email)
        ->get(0)->introducer_secondary_email->toBe($introducerUser->email)
        ->get(0)->introducer_bank_account_name->toBe($introducerGroup->account_name)
        ->get(0)->introducer_bank_account_bsb->toBe($introducerGroup->bsb_number)
        ->get(0)->introducer_bank_account_number->toBe($introducerGroup->account_number);

    expect($brokerGroup->individuals)
        ->toHaveCount(1)
        ->get(0)->id->not->toBeNull()
        ->get(0)->owning_broker_group_id->toBe($brokerGroup->id)
        ->get(0)->first_name->toBe($introducerUser->first_name)
        ->get(0)->last_name->toBe($introducerUser->last_name)
        ->get(0)->preferred_name->toBe($introducerUser->preferred_name)
        ->get(0)->phone->value()->toBe($introducerUser->phone)
        ->get(0)->email->toBe($introducerUser->email)
        ->get(0)->is_sole_trader->toBeFalse();

    expect($brokerGroup->organisations->first()->id)
        ->toBe($introducerGroup->introducerOrganisations->first()->id);
});

it('does not create an organisation for the referring group in the broker group if the broker does not use the crm', function () {
    ReferralHubAgreementTerms::factory()->available()->create();

    $referralHub = ReferralHub::factory()
        ->has(ReferralHubFee::factory()->businessFunding()->percentage()->withPercentageFees(), 'fees')
        ->has(ReferralHubFee::factory()->commercialAsset()->flatFee()->withFlatFees(), 'fees')
        // Does not use the internal CRM.
        ->for($brokerGroup = Group::factory()->mycrm()->withGroupAppManager()->withBrokerDetails()->create())
        ->open()
        ->create();

    $introducerGroup = Group::factory()->withBrokerDetails()->afx()->create();

    $introducerGroup->users()->save($introducerUser = User::factory()->referralAgreementExecutor()->create([
        'default_group_id' => $introducerGroup->id,
    ]));

    $brokerGroup->users()->save(User::factory()->referralAgreementExecutor()->create([
        'mycrm_id' => '123456',
        'default_group_id' => $brokerGroup->id,
    ]));

    $brokerGroup->groupAppManagers()->first()->update([
        'active' => 1,
    ]);

    app(ExecuteReferralHubAgreement::class)->__invoke(
        user: $introducerUser,
        referralHub: $referralHub,
    );

    expect($brokerGroup->organisations)
        ->toHaveCount(0);

    expect($introducerGroup->introducerOrganisations)
        ->toHaveCount(0);
});

it('does not create an organisation for the referring group in the broker group if one already exists', function () {
    ReferralHubAgreementTerms::factory()->available()->create();

    $referralHub = ReferralHub::factory()
        ->has(ReferralHubFee::factory()->businessFunding()->percentage()->withPercentageFees(), 'fees')
        ->has(ReferralHubFee::factory()->commercialAsset()->flatFee()->withFlatFees(), 'fees')
        ->for($brokerGroup = Group::factory()->newcrm()->withGroupAppManager()->withBrokerDetails()->create())
        ->open()
        ->create();

    $introducerGroup = Group::factory()->withBrokerDetails()->afx()->create();

    $introducerGroup->users()->save($introducerUser = User::factory()->referralAgreementExecutor()->create([
        'default_group_id' => $introducerGroup->id,
    ]));

    $brokerGroup->users()->save(User::factory()->referralAgreementExecutor()->create([
        'mycrm_id' => '123456',
        'default_group_id' => $brokerGroup->id,
    ]));

    $brokerGroup->groupAppManagers()->first()->update([
        'active' => 1,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    app(ExecuteReferralHubAgreement::class)->__invoke(
        user: $introducerUser,
        referralHub: $referralHub,
    );

    expect($brokerGroup->organisations)
        ->toHaveCount(1)
        ->get(0)->id->toBe($organisation->id);

    expect($introducerGroup->introducerOrganisations)
        ->toHaveCount(1)
        ->get(0)->id->toBe($organisation->id);

    expect($brokerGroup->organisations->first()->id)
        ->toBe($introducerGroup->introducerOrganisations->first()->id);
});

it('updates an organisation when one with the same ABN already exists.', function () {
    ReferralHubAgreementTerms::factory()->available()->create();

    $referralHub = ReferralHub::factory()
        ->has(ReferralHubFee::factory()->businessFunding()->percentage()->withPercentageFees(), 'fees')
        ->has(ReferralHubFee::factory()->commercialAsset()->flatFee()->withFlatFees(), 'fees')
        ->for($brokerGroup = Group::factory()->newcrm()->withGroupAppManager()->withBrokerDetails()->create())
        ->open()
        ->create();

    $introducerGroup = Group::factory()->withBrokerDetails()->afx()->create([
        'abn' => '11111111111',
    ]);

    $introducerGroup->users()->save($introducerUser = User::factory()->referralAgreementExecutor()->create([
        'default_group_id' => $introducerGroup->id,
    ]));

    $brokerGroup->users()->save(User::factory()->referralAgreementExecutor()->create([
        'mycrm_id' => '123456',
        'default_group_id' => $brokerGroup->id,
    ]));

    $brokerGroup->groupAppManagers()->first()->update([
        'active' => 1,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'abn' => '11111111111',
        ]);

    app(ExecuteReferralHubAgreement::class)->__invoke(
        user: $introducerUser,
        referralHub: $referralHub,
    );

    expect($brokerGroup->organisations)
        ->toHaveCount(1)
        ->get(0)->id->toBe($organisation->id)
        ->get(0)->abn->toBe('11111111111');

    expect($introducerGroup->introducerOrganisations)
        ->toHaveCount(1)
        ->get(0)->id->toBe($organisation->id)
        ->get(0)->abn->toBe('11111111111');

    expect($brokerGroup->organisations->first()->id)
        ->toBe($introducerGroup->introducerOrganisations->first()->id);
});

it('does not create an organisation when one with the same ABN and introducer group already exists.', function () {
    ReferralHubAgreementTerms::factory()->available()->create();

    $referralHub = ReferralHub::factory()
        ->has(ReferralHubFee::factory()->businessFunding()->percentage()->withPercentageFees(), 'fees')
        ->has(ReferralHubFee::factory()->commercialAsset()->flatFee()->withFlatFees(), 'fees')
        ->for($brokerGroup = Group::factory()->newcrm()->withGroupAppManager()->withBrokerDetails()->create())
        ->open()
        ->create();

    $introducerGroup = Group::factory()->withBrokerDetails()->afx()->create([
        'abn' => '11111111111',
    ]);

    $introducerGroup->users()->save($introducerUser = User::factory()->referralAgreementExecutor()->create([
        'default_group_id' => $introducerGroup->id,
    ]));

    $brokerGroup->users()->save(User::factory()->referralAgreementExecutor()->create([
        'mycrm_id' => '123456',
        'default_group_id' => $brokerGroup->id,
    ]));

    $brokerGroup->groupAppManagers()->first()->update([
        'active' => 1,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($otherGroup = Group::factory()->create())
        ->create([
            'abn' => '11111111111',
        ]);

    app(ExecuteReferralHubAgreement::class)->__invoke(
        user: $introducerUser,
        referralHub: $referralHub,
    );

    expect($brokerGroup->organisations)
        ->toHaveCount(1)
        ->get(0)->id->toBe($organisation->id)
        ->get(0)->introducer_group_id->toBe($otherGroup->id)
        ->get(0)->abn->toBe('11111111111');

    expect($introducerGroup->introducerOrganisations)
        ->toHaveCount(0);
});
