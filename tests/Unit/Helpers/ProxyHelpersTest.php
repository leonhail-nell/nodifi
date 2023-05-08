<?php

namespace Tests\Unit\Helpers;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

class ProxyHelpersTest extends TestCase
{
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

    public function britishAmericanProvider(): iterable
    {
        yield 'Australian Credit Licence' => ['Australian Credit License', 'Australian Credit Licence'];
        yield 'Authorised Credit Representative' => ['Authorised Credit Representative', 'Authorised Credit Representative'];
        yield 'Unlicenced' => ['Unlicensed', 'Unlicenced'];
        yield 'Other Licence' => ['Other License', 'Other Licence'];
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

    public function clientAgeProvider(): array
    {
        return [
            'Date instance' => [Date::parse('2005-02-24'), 18],
            'String' => ['2005-02-24', 18],
            'Null' => [null, 0],
        ];
    }
}
