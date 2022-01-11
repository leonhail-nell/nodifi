<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\InvalidApplication;
use App\Nodifi\SimpleKyc\Resources\Application;
use Illuminate\Contracts\Support\MessageBag;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CreateApplicationTest extends TestCase
{
    protected Client $client;

    public function setUp(): void
    {
        parent::setUp();

        $this->client = App::make(Client::class);
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_generates_a_reference_id_when_not_explicitly_passed_one()
    {
        tap(new Application(['abn' => '12345678901']), function ($application) {
            $this->assertNotNull($application->referenceId);
        });

        tap(new Application(['referenceId' => '']), function ($application) {
            $this->assertNotNull($application->referenceId);
        });
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_overrides_the_reference_id_when_explicitly_passed()
    {
        tap(new Application(['referenceId' => 'this-is-the-reference']), function ($application) {
            $this->assertEquals('this-is-the-reference', $application->referenceId);
        });
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_requires_a_business_number_or_company_number_to_create_an_application()
    {
        $this->expectException(ValidationException::class);

        $this->client->newApp(
            new Application()
        );

        tap($this->client->errors(), function (MessageBag $errors) {
            $this->assertTrue($errors()->has('bn'));
            $this->assertTrue($errors()->has('cn'));
        });
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_can_create_a_new_application_with_an_abn()
    {
        tap($this->client->newApp(
            new Application(['abn' => '12142682513'])
        ), function ($applicationId) {
            $this->assertTrue($this->client->isOk());
            $this->assertNotEmpty($applicationId);
            $this->assertTrue(data_get($this->client->json(), 'response'));
        });
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_can_create_a_new_application_with_an_acn()
    {
        tap($this->client->newApp(
            new Application(['acn' => '142682513'])
        ), function ($applicationId) {
            $this->assertTrue($this->client->isOk());
            $this->assertNotEmpty($applicationId);
            $this->assertTrue(data_get($this->client->json(), 'response'));
        });
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_handles_an_invalid_abn_being_sent()
    {
        $this->expectException(InvalidApplication::class);

        $this->client->newApp(
            new Application(['abn' => 'abc123456'])
        );

        $this->assertFalse($this->client->isOk());
        $this->assertTrue($this->client->hasClientError());
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_handles_an_invalid_acn_being_sent()
    {
        $this->markTestSkipped('This test causes the SimpleKYC API to throw a 500 error.');

        $this->expectException(InvalidApplication::class);

        $this->client->newApp(
            new Application(['acn' => 'abc123456'])
        );

        $this->assertFalse($this->client->isOk());
        $this->assertTrue($this->client->hasClientError());
    }
}
