<?php

namespace Tests\Unit\Helpers;

use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\LeadRelatedDataHelpers;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\User;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

class LeadRelatedDataHelpersTest extends TenantedTestCase
{
    public static function leadChannelDataProvider(): iterable
    {
        yield 'Online Loans' => ['onlineloans', 'OLOANS'];

        yield 'Loan Market' => ['loanmarket', 'LMAF'];

        yield 'Plan' => ['plan', 'LMAF'];

        yield 'Choice' => ['choice', 'LMAF'];

        yield 'Fast' => ['fast', 'LMAF'];

        yield 'Nodifi' => ['nodifi', 'NODIFI'];

        yield 'Totally Random' => ['totallyrandom', 'NODIFI'];
    }

    public static function loanTypeProvider(): iterable
    {
        yield 'Asset Finance' => ['Asset Finance', '0122e0000004Na2AAE'];

        yield 'Property Finance' => ['Property Finance', '0122e0000004Na3AAE'];

        yield 'Unsecured' => ['Unsecured', '0122e0000004Na4AAE'];

        yield 'Novated Lease' => ['Novated Lease', '0122e0000004Na2AAE'];

        yield 'Null' => [null, '0122e0000004Na2AAE'];
    }

    public static function submissionTypeProvider(): iterable
    {
        yield 'Lead Hybrid TnF' => ['Lead', 'Tick n Flick', ['hybrid-tnf' => 1, 'tnf' => 1]];

        yield 'Lead Hybrid TnF w/o form' => ['Lead', null, ['hybrid-tnf' => 1, 'tnf' => 0]];

        yield 'Lead TnF' => ['Lead', 'Tick n Flick', ['hybrid-tnf' => 0, 'tnf' => 1]];

        yield 'Lead TnF no flags' => ['Lead', 'Tick n Flick', ['hybrid-tnf' => 0, 'tnf' => 0]];

        yield 'Full Application' => ['Full Application', null, ['hybrid-tnf' => 0, 'tnf' => 0]];

        yield 'Full Application w/ Hybrid is actually a lead' => ['Lead', null, ['hybrid-tnf' => 1, 'tnf' => 0]];

        yield 'Full Application w/ TnF is actually a lead' => ['Lead', null, ['hybrid-tnf' => 0, 'tnf' => 1]];

        yield 'Full Application w/ Hybrid TnF is actually a lead' => ['Lead', null, ['hybrid-tnf' => 1, 'tnf' => 1]];

        yield 'Lead from Widget w/ Hybrid' => ['Lead', 'NodifiCX', ['hybrid-tnf' => 1, 'tnf' => 0]];

        yield 'Lead from Widget w/ Hybrid TnF' => ['Lead', 'NodifiCX', ['hybrid-tnf' => 1, 'tnf' => 1]];

        yield 'Lead from Widget w/ TnF' => ['Lead', 'NodifiCX', ['hybrid-tnf' => 0, 'tnf' => 1]];

        yield 'Lead from Widget no flags' => ['Lead', 'NodifiCX', ['hybrid-tnf' => 0, 'tnf' => 0]];

        yield 'Lead from AFX Referrals' => ['Lead', 'AFX Tick Flick', ['hybrid-tnf' => 0, 'tnf' => 0]];

        yield 'Lead from MyCRM Referrals' => ['Lead', 'MyCRM Tick Flick', ['hybrid-tnf' => 0, 'tnf' => 0]];

        yield 'Lead from Unbounce Referrals' => ['Lead', 'Unbounce', ['hybrid-tnf' => 0, 'tnf' => 0]];
    }

    public static function childProvider(): array
    {
        return [
            'ChildExists' => [
                123,
                [
                    [
                        'id' => 123,
                        'relationships' => [
                            'child' => [
                                'data' => [
                                    'id' => 321,
                                ],
                            ],
                        ],
                    ],
                ],
                321,
            ],
            'ChildEmpty' => [
                345,
                [
                    [
                        'id' => 345,
                        'relationships' => [
                            'child' => null,
                        ],
                    ],
                ],
                false,
            ],
        ];
    }

    public static function locationProvider(): iterable
    {
        yield 'Happy Results' => [
            [
                'postcode' => '3188',
                'suburb' => 'HAMPTON EAST',
            ],
            'a4P6F000000WoiDUAS',
        ];

        yield 'No Results' => [
            [
                'postcode' => '1234',
                'suburb' => 'CHOCO LING',
            ],
            null,
        ];
    }

    /**
     * @test
     *
     * @dataProvider leadChannelDataProvider
     */
    public function it_correctly_identifies_the_lead_channel(string $domain, string $channel): void
    {
        $originalDomain = tenant()->domains->first()->domain;

        $this->setTenantDomain("{$domain}.localhost");

        $this->assertSame($channel, LeadRelatedDataHelpers::getChannel());

        $this->setTenantDomain($originalDomain);
    }

    /**
     * @test
     *
     * @dataProvider loanTypeProvider
     */
    public function it_should_return_correct_record_type_id_for_loan_type(?string $loan_type, string $record_type_id): void
    {
        $this->assertSame($record_type_id, LeadRelatedDataHelpers::getLeadRecordType($loan_type));
    }

    /** @test */
    public function it_handles_invalid_record_type(): void
    {
        $this->assertNull(LeadRelatedDataHelpers::getRecordTypeId('lkjhsdf', 'sdkjh'));
    }

    /**
     * @test
     *
     * @dataProvider submissionTypeProvider
     */
    public function it_should_return_correct_submission_type(string $expected, ?string $form, array $applicationData): void
    {
        /** @var \App\Models\Application\Person $application */
        $application = Application::factory()->create([
            'hybrid_tnf' => data_get($applicationData, 'hybrid-tnf'),
            'tnf' => data_get($applicationData, 'tnf'),
        ]);

        $application->leads()->save(
            Lead::factory()->make([
                'form' => $form,
            ])
        );

        $this->assertSame($expected, LeadRelatedDataHelpers::setSubmissionType($application));
    }

    /**
     * @test
     *
     * @dataProvider childProvider
     */
    public function it_should_return_related_relationship_id(
        int $partID,
        array $resource,
        $response,
    ) {
        $this->assertSame($response, LeadRelatedDataHelpers::getRelatedRelationshipId($partID, 'child', $resource));
    }

    /**
     * @test
     *
     * @dataProvider locationProvider
     */
    public function it_should_return_location_object_id(
        array $attributes,
        ?string $expected,
    ) {
        $this->assertSame($expected, LeadRelatedDataHelpers::getLocation($attributes));
    }

    /** @test */
    public function it_will_set_the_introducer_if_application_belongs_to_manheim(): void
    {
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $group = Group::factory()->create([
            'name' => 'Manheim',
            'slug' => 'manheim',
        ]);

        $application = Application::factory()->create([
            'group_id' => $group->id,
            'owner_user_id' => null,
        ]);

        User::factory()
            ->hasAttached($group)
            ->groupAppManager()
            ->create([
                'username' => 'manheim',
                'default_group_id' => $group->id,
            ]);

        $this->assertSame([
            'Introducer__c' => 420,
            'Referral_Partner__c' => 'Nodifi Partner',
            'Partner_Group__c' => null,
            'Nod_Group__c' => '',
        ], LeadRelatedDataHelpers::setIntroducerAndSupport($application));
    }

    /** @test */
    public function it_will_return_an_empty_array_if_guest_user_and_not_manheim(): void
    {
        $application = Application::factory()->create([
            'group_id' => Group::factory()->create()->id,
            'owner_user_id' => null,
        ]);

        $this->assertEmpty(LeadRelatedDataHelpers::setIntroducerAndSupport($application));
    }

    /** @test */
    public function it_returns_lead_submission_type_if_group_is_manheim(): void
    {
        $group = Group::factory()->create([
            'name' => 'Manheim',
            'slug' => 'manheim',
        ]);

        $application = Application::factory()->create([
            'group_id' => $group->id,
            'owner_user_id' => null,
        ]);

        $this->assertSame('Lead', LeadRelatedDataHelpers::setSubmissionType($application));
    }
}
