<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Scenarios;

use App\Actions\Scenarios\ConvertToApplication;
use App\Enums\YesNo;
use App\Exceptions\ScenarioException;
use App\Http\Requests\Pages\Scenarios\ConvertToApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Business;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Kinds\Person as KindsPerson;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TenantedTestCase;

/**
 * @group Scenarios
 */
class ConvertToApplicationTest extends TenantedTestCase
{
    public static function convertsAScenarioToAnActionDataProvider(): iterable
    {
        yield 'Consumer Individual' => [
            [
                'first_name' => 'Barney',
                'last_name' => 'Rubble',
                'mobile' => '0412 345 678',
                'email' => 'barney@rubble.test',
                'application_type' => 'Consumer - Individual',
            ],
            1,
            'individual',
            'applicant',
            0,
            '',
        ];

        yield 'Consumer Joint' => [
            [
                'first_name' => 'Barney',
                'last_name' => 'Rubble',
                'mobile' => '0412 345 678',
                'email' => 'barney@rubble.test',
                'application_type' => 'Consumer - Joint',
            ],
            2,
            'individual',
            'applicant',
            0,
            '',
        ];

        yield 'Commercial Company' => [
            [
                'first_name' => 'Barney',
                'last_name' => 'Rubble',
                'mobile' => '0412 345 678',
                'email' => 'barney@rubble.test',
                'application_type' => 'Commercial - Company',
                'person_part_kind' => '3-3',
            ],
            1,
            'company',
            'beneficialOwner',
            1,
            'company',
        ];

        yield 'Commercial Partnership' => [
            [
                'first_name' => 'Barney',
                'last_name' => 'Rubble',
                'mobile' => '0412 345 678',
                'email' => 'barney@rubble.test',
                'application_type' => 'Commercial - Partnership',
            ],
            1,
            'partnership',
            'partner',
            1,
            'partnership',
        ];

        yield 'Commercial Trust Individual' => [
            [
                'first_name' => 'Barney',
                'last_name' => 'Rubble',
                'mobile' => '0412 345 678',
                'email' => 'barney@rubble.test',
                'application_type' => 'Commercial - Trust - Individual Trustee',
            ],
            1,
            'trust',
            'trustee',
            1,
            'trust',
        ];

        yield 'Commercial Trust Company' => [
            [
                'first_name' => 'Barney',
                'last_name' => 'Rubble',
                'mobile' => '0412 345 678',
                'email' => 'barney@rubble.test',
                'application_type' => 'Commercial - Trust - Company Trustee',
                'person_part_kind' => '3-4',
            ],
            1,
            'trust',
            'director',
            2,
            'trust',
        ];

        yield 'Commercial Sole Trader' => [
            [
                'first_name' => 'Barney',
                'last_name' => 'Rubble',
                'mobile' => '0412 345 678',
                'email' => 'barney@rubble.test',
                'application_type' => 'Commercial - Sole Trader',
            ],
            1,
            'soleTrader',
            'applicant',
            0,
            '',
        ];

        yield 'Commercial Chattel Mortgage' => [
            [
                'first_name' => 'Barney',
                'last_name' => 'Rubble',
                'mobile' => '0412 345 678',
                'email' => 'barney@rubble.test',
                'application_type' => 'Commercial - PAYG Chattel Mortgage',
            ],
            1,
            'individual',
            'applicant',
            0,
            '',
        ];
    }

    /**
     * @test
     *
     * @dataProvider convertsAScenarioToAnActionDataProvider
     */
    public function it_converts_a_scenario_to_an_action(
        array $payload,
        int $expectedAmountOfPeople,
        string $expectedLoanKind,
        string $expectedPersonPartKind,
        int $expectedAmountOfBusinesses,
        string $expectedBusinessKind,
    ): void {
        $action = $this->app->get(ConvertToApplication::class);

        $scenario = Application::factory()->scenario()->create();

        $application = $action(ConvertToApplicationRequest::create('', '', $payload), $scenario);

        $this->assertInstanceOf(Application::class, $application);
        $this->assertEquals(ApplicationStage::active()->value, $application->stage);
        $this->assertEquals(ApplicationStatus::draft()->value, $application->status);

        $loan = $application->loan;
        $this->assertEquals(Loan::{$expectedLoanKind}()->value, $loan->kind_id);
        $this->assertEquals(LoanType::assetFinance()->value, $loan->loan_type);

        $person = $application->people->first();
        $this->assertEquals($expectedAmountOfPeople, $application->people->count());
        $this->assertEquals(KindsPerson::individual()->value, $person->kind_id);
        $this->assertEquals($payload['first_name'], $person->first_name);
        $this->assertEquals($payload['last_name'], $person->last_name);
        $this->assertEquals($payload['email'], $person->email);
        $this->assertEquals($payload['mobile'], $person->mobile_phone);
        $this->assertEquals(Part::{$expectedPersonPartKind}()->value, $person->parentParts->first()->kind_id);

        $business = $application->businesses->first();
        $this->assertCount($expectedAmountOfBusinesses, $application->businesses);

        if ($business) {
            $this->assertEquals(Business::{$expectedBusinessKind}()->value, $business->kind_id);
            $this->assertEquals('19619419028', $business->abn_number);
            $this->assertEquals(YesNo::Yes->value, $business->gst_registered);
        }
    }

    /**
     * @test
     */
    public function it_throws_an_error_when_scenario_has_no_lead(): void
    {
        $action = $this->app->get(ConvertToApplication::class);

        $scenario = Application::factory()->scenario()->create();
        $scenario->leads()->delete();

        $this->expectException(ScenarioException::class);
        $this->expectExceptionCode(1);

        $action(ConvertToApplicationRequest::create('', '',
            [
                'first_name' => 'Barney',
                'last_name' => 'Rubble',
                'mobile' => '0412 345 678',
                'email' => 'barney@rubble.test',
                'application_type' => 'Consumer - Individual',
            ]
        ), $scenario);
    }
}
