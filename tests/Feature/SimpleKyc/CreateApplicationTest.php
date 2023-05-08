<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Resources\Application;
use Illuminate\Contracts\Support\MessageBag;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;

/**
 * @group SimpleKyc
 */
class CreateApplicationTest extends SimpleKyc
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = App::make(Client::class);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_requires_a_business_number_or_company_number_to_create_an_application(): void
    {
        $this->expectException(ValidationException::class);

        $this->client->createApplication(
            new Application()
        );

        tap($this->client->errors(), function (MessageBag $errors) {
            $this->assertTrue($errors()->has('bn'));
            $this->assertTrue($errors()->has('cn'));
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_create_a_new_application_with_an_abn(): void
    {
        tap($this->client->createApplication(
            Application::forBusiness('12142682513')
        ), function (Application $application) {
            $this->assertTrue($this->client->isOk());
            $this->assertTrue(data_get($this->client->json(), 'response'));

            $this->assertInstanceOf(Application::class, $application);
            $this->assertNotNull($application->applicationId);
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_create_a_new_application_with_an_acn(): void
    {
        tap($this->client->createApplication(
            Application::forCompany('142682513')
        ), function ($application) {
            $this->assertTrue($this->client->isOk());
            $this->assertTrue(data_get($this->client->json(), 'response'));

            $this->assertInstanceOf(Application::class, $application);
            $this->assertNotNull($application->applicationId);
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_an_invalid_abn_being_sent(): void
    {
        $this->expectException(ValidationException::class);

        $this->client->createApplication(
            Application::forBusiness('abc123456')
        );
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_an_invalid_acn_being_sent(): void
    {
        $this->expectException(ValidationException::class);

        $this->client->createApplication(
            Application::forCompany('abc123456')
        );
    }
}
