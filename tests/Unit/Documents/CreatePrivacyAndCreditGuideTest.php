<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Box\DataTransferObjects\SignRequest;
use App\Box\Requests\UploadFile;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Models\Application\Application;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Date;
use Mockery\MockInterface;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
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

        $primaryApplicant = $application->primaryApplicant()->refresh();

        $signRequest = new SignRequest(
            id: $this->faker->uuid,
            url: $this->faker->url,
            status: 'successful'
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($application, $primaryApplicant, $signRequest) {
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs("Privacy-{$application->id}-{$primaryApplicant->id}.docx")->once()->andReturn(new File(['id' => 'privacy-file-id', 'name' => "Privacy-{$application->id}->{$primaryApplicant->id}.docx"]));
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs("CreditGuideAndQuote-{$application->id}-{$primaryApplicant->id}.docx")->once()->andReturn(new File(['id' => 'pccg-file-id', 'name' => "CreditGuideAndQuote-{$application->id}-{$primaryApplicant->id}.docx"]));
            $mock->shouldReceive('createSignRequest')->once()->withSomeOfArgs($application->primaryApplicant()->privacyDisclosure->email, ['privacy-file-id', 'pccg-file-id'])->andReturn($signRequest);
        });

        CreatePrivacyAndCreditGuide::dispatch($application->primaryApplicant());

        tap($privacyDisclosure->fresh(), function (PrivacyDisclosure $privacyDisclosure) use ($signRequest) {
            $this->assertEquals($signRequest->id, $privacyDisclosure->document_id);
            $this->assertEquals($signRequest->url, $privacyDisclosure->url);

            $this->assertSame($privacyDisclosure->sent_at->toDateTimeString(), Date::now()->toDateTimeString());
            $this->assertNull($privacyDisclosure->signed_at);
            $this->assertFalse($privacyDisclosure->isSigned());
        });

        $this->assertFileDoesNotExist(base_path("Privacy-{$application->id}-{$primaryApplicant->id}.docx"));
        $this->assertFileDoesNotExist(base_path("CreditGuideAndQuote-{$application->id}-{$primaryApplicant->id}.docx"));
    }

    /** @test */
    public function it_will_error_if_there_is_no_privacy_disclosure()
    {
        $this->expectException(DocumentGenerationFailed::class);

        CreatePrivacyAndCreditGuide::dispatch(
            Application::factory()->consumerIndividual()->targetAssister()->create()->primaryApplicant(),
        );
    }

    /** @test */
    public function it_will_error_if_there_is_no_current_privacy_disclosure()
    {
        $this->expectException(DocumentGenerationFailed::class);

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->create();

        $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->expired()->make()
        );

        CreatePrivacyAndCreditGuide::dispatch($application->primaryApplicant());
    }

    /** @test */
    public function it_will_error_if_privacy_disclosure_is_unable_to_upload()
    {
        $this->expectException(DocumentGenerationFailed::class);

        Saloon::fake([
            UploadFile::class => MockResponse::fixture('box-response-error'),
        ]);

        /** @var Application $application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->create();

        $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make()
        );

        CreatePrivacyAndCreditGuide::dispatch($application->primaryApplicant());
    }
}
