<?php

declare(strict_types=1);

use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Actions\Agreement\GenerateReferralHubAgreementDocument;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GenerateReferralHubAgreementDocument::class, function () {
    it('generates a pdf', function () {
        $agreement = ReferralHubAgreement::factory()->create([
            'rendered_terms' => 'some terms',
        ]);

        app(GenerateReferralHubAgreementDocument::class)->__invoke($agreement);

        expect($agreement->document_path)->not->toBeNull();
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('will throw if there are no referral hub agreement executors', function () {
        $agreement = ReferralHubAgreement::factory()->create([
            'rendered_terms' => 'some terms',
        ]);

        $agreement->referralHub->group->users()->delete();

        expect(function () use ($agreement) {
            app(GenerateReferralHubAgreementDocument::class)->__invoke($agreement);
        })->toThrow(RuntimeException::class)
            ->and($agreement->document_path)->toBeNull();
    });
});
