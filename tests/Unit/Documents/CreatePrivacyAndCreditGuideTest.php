<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Box\DataTransferObjects\SignRequest;
use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Models\Application\Application;
use App\Models\Application\PrivacyDisclosure;
use Exception;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Date;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-CreditGuide
 * @group DocumentGeneration-PrivacyDisclosure
 */
class CreatePrivacyAndCreditGuideTest extends TenantedTestCase
{
    use WithFaker;

    /** @test */
    public function it_generates_a_combined_privacy_and_credit_guide_from_templates_and_updates_the_applicant_for_assister()
    {
        $this->freezeTime();

        /** @var Application $application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->create();

        $privacyDisclosure = $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make()
        );

        $signRequest = new SignRequest(
            id: $this->faker->uuid,
            url: $this->faker->url,
            status: 'successful'
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($application, $signRequest) {
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs("Privacy-{$application->id}.docx")->once()->andReturn(new File(['id' => 'privacy-file-id', 'name' => "Privacy-{$application->id}.docx"]));
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs("CreditGuideAndQuote-{$application->id}.docx")->once()->andReturn(new File(['id' => 'pccg-file-id', 'name' => "CreditGuideAndQuote-{$application->id}.docx"]));
            $mock->shouldReceive('createSignRequest')->once()->withSomeOfArgs($application->primaryApplicant()->privacyDisclosure->email, ['privacy-file-id', 'pccg-file-id'])->andReturn($signRequest);
        });

        CreatePrivacyAndCreditGuide::dispatch($application);

        $primaryApplicant = $application->primaryApplicant()->refresh();

        $this->assertEquals($signRequest->id, $primaryApplicant->privacyDisclosure->document_id);
        $this->assertEquals($signRequest->url, $primaryApplicant->privacyDisclosure->url);

        tap($privacyDisclosure->fresh(), function (PrivacyDisclosure $privacyDisclosure) {
            $this->assertSame($privacyDisclosure->sent_at->toDateTimeString(), Date::now()->toDateTimeString());
            $this->assertNull($privacyDisclosure->signed_at);
            $this->assertFalse($privacyDisclosure->isSigned());
        });

        $this->assertFileDoesNotExist(base_path("Privacy-{$application->id}.docx"));
        $this->assertFileDoesNotExist(base_path("CreditGuideAndQuote-{$application->id}.docx"));
    }

    /** @test */
    public function it_will_error_if_there_is_no_privacy_disclosure()
    {
        $this->expectException(Exception::class);

        CreatePrivacyAndCreditGuide::dispatch(
            Application::factory()->consumerIndividual()->targetAssister()->create(),
        );
    }

    /** @test */
    public function it_will_error_if_there_is_no_current_privacy_disclosure()
    {
        $this->expectException(Exception::class);

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->create();

        $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->expired()->make()
        );

        CreatePrivacyAndCreditGuide::dispatch($application);
    }
}
