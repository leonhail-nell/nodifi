<?php

declare(strict_types=1);

use App\SMS\SaloonRequests\SendSMSRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TestCase;

uses(TestCase::class);

it('sends a sms message', function () {
    Saloon::fake([
        SendSMSRequest::class => MockResponse::fixture('sms/successful_sms'),
    ]);

    $request = new SendSMSRequest('0423350768', 'This is a test of the computers navigational systems.', 'Nodifi');

    expect($request->body()->all())->toMatchSnapshot();

    $response = $request->send();

    $this->assertTrue($response->successful());

    expect($response->json())->toMatchSnapshot();
});
