<?php

namespace Tests\Unit\Helpers;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Application;
use App\Models\Application\Income;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

class ProxyHelpersTest extends TenantedTestCase
{
    public static function britishAmericanProvider(): iterable
    {
        yield 'Australian Credit Licence' => ['Australian Credit License', 'Australian Credit Licence'];

        yield 'Authorised Credit Representative' => ['Authorised Credit Representative', 'Authorised Credit Representative'];

        yield 'Unlicenced' => ['Unlicensed', 'Unlicenced'];

        yield 'Other Licence' => ['Other License', 'Other Licence'];
    }

    public static function clientAgeProvider(): array
    {
        return [
            'Date instance' => [Date::parse('2005-02-24'), 18],
            'String' => ['2005-02-24', 18],
            'Null' => [null, 0],
        ];
    }

    public static function datesProvider(): array
    {
        return [
            'Over years' => ['2016-08-01', '2019-08-01', 36.5],
            'Within a year' => ['2019-10-01', '2019-11-30', 2.0],
        ];
    }

    /**
     * @test
     *
     * @dataProvider britishAmericanProvider
     */
    public function it_corrects_british_credit_authority_type(string $british, string $american): void
    {
        $payload = [
            'type' => 'salesforce-account-provision',
            'attributes' => [
                'input' => [
                    'business' => [
                        'credit_authority_type' => $british,
                    ],
                ],
            ],
        ];

        $inputs = ProxyHelpers::standardPayload($payload);

        $this->assertSame($american, $inputs['business']['creditAuthorityType']);
    }

    /** @test */
    public function it_restricts_length_of_legal_business_name(): void
    {
        $payload = [
            'type' => 'salesforce-account-provision',
            'attributes' => [
                'input' => [
                    'business' => [
                        'legal_business_name' => 'Victorian Property Finance Pty Ltd as trustee for The Doug and Claire Owens Family Trust',
                    ],
                ],
            ],
        ];

        $inputs = ProxyHelpers::standardPayload($payload);

        $this->assertSame(
            'Victorian Property Finance Pty Ltd as trustee for The Doug and Claire Owens Fami',
            $inputs['business']['legalBusinessName']
        );
    }

    /** @test */
    public function it_restricts_length_of_partner_name(): void
    {
        $payload = [
            'type' => 'salesforce-account-provision',
            'attributes' => [
                'input' => [
                    'business' => [
                        'partner_name' => 'Victorian Property Finance Pty Ltd as trustee for The Doug and Claire Owens Family Trust',
                    ],
                ],
            ],
        ];

        $inputs = ProxyHelpers::standardPayload($payload);

        $this->assertSame(
            'Victorian Property Finance Pty Ltd as trustee for The Doug and Claire Owens Fami',
            $inputs['business']['partnerName']
        );
    }

    /**
     * @test
     *
     * @dataProvider clientAgeProvider
     */
    public function it_calculates_client_age($date, int $age): void
    {
        Carbon::setTestNow('2023-02-24');

        $this->assertSame($age, ProxyHelpers::getClientAge($date));
    }

    /**
     * @test
     *
     * @dataProvider datesProvider
     */
    public function it_correctly_returns_term_previous_employment(
        string $startDate,
        string $endDate,
        float $expected,
    ): void {
        $application = Application::factory()->create();

        $application->incomes()->save(
            Income::factory()->previousPaygEmployment()->create([
                'start_date' => $startDate,
                'end_date' => $endDate,
            ])
        );

        $this->assertSame($expected, ProxyHelpers::getTimeInPreviousEmploymentMonths($application->incomes));
    }

    /** @test */
    public function it_returns_zero_when_incomes_has_no_previous_employment(): void
    {
        $application = Application::factory()->create();

        $application->incomes()->save(
            Income::factory()->currentPaygEmployment()->create()
        );

        $application->incomes()->save(
            Income::factory()->secondaryAgePension()->create()
        );

        $this->assertSame(0, ProxyHelpers::getTimeInPreviousEmploymentMonths($application->incomes));
    }
}
