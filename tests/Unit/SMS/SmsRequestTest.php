<?php

namespace Tests\Unit\SMS;

use App\SMS\Requests\SendSMSRequest;
use Saloon\Helpers\MockConfig;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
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

        $this->assertMatchesSnapshot($request->body()->all());

        $response = $request->send();

        $this->assertTrue($response->successful());

        $this->assertMatchesJsonSnapshot($response->json());
    }
}
