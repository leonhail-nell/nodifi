<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\SimpleKycError;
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
     * @group SimpleKyc-Integration
     */
    public function it_requires_a_business_number_or_company_number_to_create_an_application()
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
     * @group SimpleKyc-Integration
     */
    public function it_can_create_a_new_application_with_an_abn()
    {
        tap($this->client->createApplication(
            Application::forBusiness('12142682513')
        ), function (Application $application) {
            $this->assertTrue($this->client->isOk());
            $this->assertTrue(data_get($this->client->json(), 'response'));

            $this->assertInstanceOf(Application::class, $application);
            $this->assertNotNull($application->id);
        });
    }

    /**
     * @test
     * @group SimpleKyc-Integration
     */
    public function it_can_create_a_new_application_with_an_acn()
    {
        tap($this->client->createApplication(
            Application::forCompany('142682513')
        ), function ($application) {
            $this->assertTrue($this->client->isOk());
            $this->assertTrue(data_get($this->client->json(), 'response'));

            $this->assertInstanceOf(Application::class, $application);
            $this->assertNotNull($application->id);
        });
    }

    /**
     * @test
     * @group SimpleKyc-Integration
     */
    public function it_handles_an_invalid_abn_being_sent()
    {
        $this->expectException(SimpleKycClientException::class);
        $this->expectExceptionCode(SimpleKycError::CODE_BAD_REQUEST);

        $this->client->createApplication(
            Application::forBusiness('abc123456')
        );
    }

    /**
     * @test
     * @group SimpleKyc-Integration
     */
    public function it_handles_an_invalid_acn_being_sent()
    {
        $this->expectException(SimpleKycClientException::class);
        $this->expectExceptionCode(SimpleKycError::CODE_SERVER_ERROR);

        $this->client->createApplication(
            Application::forCompany('abc123456')
        );
    }
}
