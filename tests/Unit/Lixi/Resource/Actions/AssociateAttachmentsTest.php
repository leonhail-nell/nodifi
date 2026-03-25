<?php

declare(strict_types=1);

use App\Box\Requests\TokenRequest;
use App\Box\Requests\UploadFile;
use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociateAttachments;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Facades\Http;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer;
use Lcobucci\JWT\Signer\Key\InMemory;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

use function Pest\Laravel\spy;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociateAttachments::class, function () {
    it('dispatches attachments to be fetched and stored in box', function () {
        app()->singleton(Configuration::class, function () {
            /** @var \Lcobucci\JWT\Signer&\PHPUnit\Framework\MockObject\MockObject $signer */
            $signer = spy(Signer::class);
            $key = InMemory::plainText('private');

            return Configuration::forSymmetricSigner($signer, $key);
        });

        Http::fake([
            '*' => 'here be file contents',
        ]);

        Saloon::fake([
            TokenRequest::class => MockResponse::make(['access_token' => 'the_box_token', 'expires_in' => 3912]),
            UploadFile::class => MockResponse::make(['entries' => [['id' => '1', 'name' => 'signature.png']]]),
            UploadFile::class => MockResponse::make(['entries' => [['id' => '2', 'name' => 'creditGuide.pdf']]]),
            UploadFile::class => MockResponse::make(['entries' => [['id' => '3', 'name' => 'brokerPrivacyDisclosure.pdf']]]),
            UploadFile::class => MockResponse::make(['entries' => [['id' => '4', 'name' => 'creditQuote.pdf']]]),
            UploadFile::class => MockResponse::make(['entries' => [['id' => '5', 'name' => 'licence_front.jpeg']]]),
            UploadFile::class => MockResponse::make(['entries' => [['id' => '6', 'name' => 'credit_report.pdf']]]),
            UploadFile::class => MockResponse::make(['entries' => [['id' => '7', 'name' => 'licence_back.jpeg']]]),
            UploadFile::class => MockResponse::make(['entries' => [['id' => '8', 'name' => 'medicare_card.png']]]),
        ]);

        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->withLoan()->withBox()->create()->load('box')
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-pkg-0b0f971b-fd49-4857-ade9-5e23ad620ecf')));

        $this->invokeAction(AssociateAttachments::class, $traveler);

        Saloon::mockClient()->assertSentInOrder([
            TokenRequest::class,
            fn (UploadFile $file) => $file->body()->get('file')->filename === 'att-294f693d-934a-4b39-ad95-33dc78db7d5b_signature.png'
                && $file->body()->get('file')->value === 'here be file contents',
            fn (UploadFile $file) => $file->body()->get('file')->filename === 'att-959e5f30-72a5-4542-ae46-e8aba3587e38_creditGuide.pdf'
                && $file->body()->get('file')->value === 'here be file contents',
            fn (UploadFile $file) => $file->body()->get('file')->filename === 'att-bf90bf79-4df2-4712-9969-8b8844600767_brokerPrivacyDisclosure.pdf'
                && $file->body()->get('file')->value === 'here be file contents',
            fn (UploadFile $file) => $file->body()->get('file')->filename === 'att-aedf18d3-0408-429a-952e-1c1770b1b458_creditQuote.pdf'
                && $file->body()->get('file')->value === 'here be file contents',
            fn (UploadFile $file) => $file->body()->get('file')->filename === 'att-ca24fd2e-6eb6-485e-be96-cb3879883e49_licence_front.jpeg'
                && $file->body()->get('file')->value === 'here be file contents',
            fn (UploadFile $file) => $file->body()->get('file')->filename === 'att-aa75fb58-04be-49e3-9179-d4d4cc86f11a_credit_report.pdf'
                && $file->body()->get('file')->value === 'here be file contents',
            fn (UploadFile $file) => $file->body()->get('file')->filename === 'att-b97ae156-9d7d-42d1-9fbd-cd12d7a7ccdd_licence_back.jpeg'
                && $file->body()->get('file')->value === 'here be file contents',
            fn (UploadFile $file) => $file->body()->get('file')->filename === 'att-26be3684-26af-4773-a040-f0aa1387b681_medicare_card.png'
                && $file->body()->get('file')->value === 'here be file contents',
        ]);
    });

    it('handles privacy and credit guide', function () {
        test()->travelTo('2025-04-28 12:03:00');
        test()->freezeTime();

        app()->singleton(Configuration::class, function () {
            /** @var \Lcobucci\JWT\Signer&\PHPUnit\Framework\MockObject\MockObject $signer */
            $signer = spy(Signer::class);
            $key = InMemory::plainText('private');

            return Configuration::forSymmetricSigner($signer, $key);
        });

        Http::fake([
            '*' => 'this is the privacy and credit guide',
        ]);

        Saloon::fake([
            TokenRequest::class => MockResponse::make(['access_token' => 'the_box_token', 'expires_in' => 3912]),
            UploadFile::class => MockResponse::make([
                'entries' => [
                    [
                        'id' => 'b91e740c-8470-4403-b904-51767338d55b',
                        'name' => 'privacyAndCreditGuide.pdf',
                    ],
                ],
            ]),
        ]);

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->withLoan()->withBox()->create()->load('box');

        $traveler = LixiTraveler::make()->setApplication(
            $application->load('box')
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-pkg-0b0f971b-fd49-4857-ade9-5e23ad620ecf-credit-privacy')));

        $traveler->setFamResource(
            'person-24cc2de7-e019-4b7f-a645-1200165812ae',
            $application->people()->save(Person::factory([
                'first_name' => 'Private',
                'middle_name' => null,
                'last_name' => 'Citizen',
                'mobile_phone' => '0498765432',
                'email' => 'private.citizen@nodifi.test',
            ])->applicant()->create())->id
        );

        $this->invokeAction(AssociateAttachments::class, $traveler);

        Saloon::mockClient()->assertSentInOrder([
            TokenRequest::class,
            fn (UploadFile $file) => $file->body()->get('file')->filename === 'att-959e5f30-72a5-4542-ae46-e8aba3587e38_privacyAndCreditGuide.pdf'
                && $file->body()->get('file')->value === 'this is the privacy and credit guide',
        ]);

        expect($application->primaryApplicant()->privacyDisclosure)
            ->not->toBeNull()
            ->document_id->toBe('b91e740c-8470-4403-b904-51767338d55b')
            ->status->toBe(PrivacyDisclosureStatus::Current)
            ->first_name->toBe('Private')
            ->middle_name->toBeNull()
            ->last_name->toBe('Citizen')
            ->phone->toBe('0498765432')
            ->email->toBe('private.citizen@nodifi.test')
            ->sent_at->toDateTimeString()->toBe('2025-04-28 12:03:00')
            ->signed_at->toDateTimeString()->toBe('2025-04-28 12:03:00')
            ->expires_at->toDateString()->toBe('2025-05-27');
    });
});
