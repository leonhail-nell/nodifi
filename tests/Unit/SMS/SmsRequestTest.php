<?php

namespace Tests\Unit\SMS;

use App\SMS\Requests\SendSMSRequest;
use Sammyjo20\Saloon\Helpers\MockConfig;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Saloon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

class SmsRequestTest extends TestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_sends_a_sms_message()
    {
        MockConfig::setFixturePath('tests/fixtures/saloon');

        Saloon::fake([
            SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
        ]);

        $request = new SendSMSRequest('0423350768', 'This is a test of the computers navigational systems.', 'Nodifi');

        $this->assertMatchesSnapshot($request->defaultData());

        $response = $request->send();

        $this->assertTrue($response->successful());

        $this->assertMatchesJsonSnapshot($response->json());
    }
}
