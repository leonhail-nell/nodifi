<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationDataResponse;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class GetApplicationDataTest extends TestCase
{
    protected FakeSimpleKycClient $client;

    public function setUp(): void
    {
        parent::setUp();

        $this->app->singleton(Client::class, FakeSimpleKycClient::class);

        $this->client = App::make(Client::class);
    }

    /**
     * @test
     * @group SimpleKyc-Unit
     * @dataProvider getApplicationDataResponseProvider
     */
    public function it_transforms_a_get_application_data_response(string $id, string $fixture)
    {
        $response = $this
            ->client
            ->overrideResponse("simplekyc-api-response-getApplicationData-{$fixture}")
            ->getApplicationData(Application::forId($id));

        $this->assertInstanceOf(GetApplicationDataResponse::class, $response);
    }

    /**
     * @test
     * @group SimpleKyc-Unit
     */
    public function it_handles_gst_validity_dates()
    {
        $response = $this->client->getApplicationData(Application::forId('3929-1272-4948-3539'));

        $this->markTestIncomplete('Ensure we handle dates');
    }

    public function getApplicationDataResponseProvider()
    {
        return [
            'A FINE BALANCE PTY LTD' => ['3929-1272-4948-3539', 'a-fine-balance'],
            'AMERICAN EXPRESS AUSTRALIA LIMITED' => ['8200-2396-7882-4078', 'american-express-limited'],
            'BEAR BEAR PTY LTD' => ['9725-7992-5566-4261', 'bear-bear'],
            'CREDIT DATA SOLUTIONS PTY LTD' => ['3285-4024-4257-4958', 'credit-data-solutions'],
            'ILLION (NOMINEES) PTY LTD' => ['8808-9054-6696-3758', 'illion-nominees'],
            'ROSA VERITAS INC' => ['7954-7549-6420-8933', 'rosa-veritas'],

            // Specific entity types
            'HEARTBEAT CENTRE INCORPORATED' => ['6161-1013-8836-3098', 'heartbeat-centre'], // Charity
            'ROYAL AUTOMOBILE ASSOCIATION OF SOUTH AUSTRALIA' => ['4965-6438-5927-5447', 'raa-of-sa'], // Association
            'The Trustee for LDF Discretionary Trust' => ['9737-1982-4007-5395', 'ldf-discretionary-trust'], // Trust
            'Department of Justice' => ['4819-5889-8690-4403', 'dept-of-justice'], // Trust
            'DEPARTMENT OF EDUCATION' => ['4153-4004-9725-1676', 'dept-of-education'], // Government Body
            'DEPARTMENT OF DEFENCE' => ['2430-4957-3329-7458', 'dept-of-defence'], // Government Body
            'A.K ATTENBOROUGH & D.J RICH' => ['7694-7084-2814-4170', 'attenborough-rich'], // Partnership
            'THE TRUSTEE FOR LYON DAVEY TRUST' => ['1848-8544-5271-7587', 'trustee-for-lyon-davey'], // Partnership
        ];
    }
}
