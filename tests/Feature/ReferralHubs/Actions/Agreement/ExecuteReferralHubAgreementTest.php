<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Models\Application\ReferralHubFee;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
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

        Queue::assertPushed(PspSyncIntroducer::class, function (PspSyncIntroducer $job) {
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
