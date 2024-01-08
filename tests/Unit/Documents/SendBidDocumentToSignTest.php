<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Box\DataTransferObjects\SignRequest;
use App\Documents\Exceptions\SendBoxSignFailed;
use App\Documents\Jobs\SendBidDocumentToSign;
use App\Models\Application as Models;
use App\Models\Application\Bid;
use App\User;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

class SendBidDocumentToSignTest extends TenantedTestCase
{
    use WithFaker;
    use MocksSnowflakes;

    /** @test */
    public function it_sends_bid_pdf_to_sign_by_the_applicant_and_broker()
    {
        $this->freezeTime();

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory([
            'guid' => 'test-guid',
        ])->owned()->consumerIndividual()->create();

        $application->bid()->save(
            Bid::factory()->make([
                'updated_at' => '2023-10-09 10:46:10',
            ])
        );

        $application->primaryApplicant()->update([
            'first_name' => 'Bid Document',
            'last_name' => 'BoxSignTest',
            'email' => 'applicant.email@test.com',
        ]);

        $application->owner->update([
            'email' => 'owner.email@test.com',
        ]);

        $signRequest = new SignRequest(
            id: $this->faker->uuid,
            url: null,
            status: 'successful'
        );

        Storage::putFileAs(
            "files/bids/{$application->guid}",
            UploadedFile::fake()->create($application->bid->bidFilename),
            $application->bid->bidFilename,
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($signRequest) {
            $mock->shouldReceive('uploadFromStorage')->withSomeOfArgs(
                'files/bids/test-guid/Game Plan-Bid Document BoxSignTest-20231009104610.pdf'
            )->once()->andReturn(new File([
                'id' => 'bid-pdf-file-id',
                'name' => 'Game Plan-Bid Document BoxSignTest-20231009104610.pdf',
            ]));
            $mock->shouldReceive('createSignRequest')->withSomeOfArgs([
                'owner.email@test.com',
                'applicant.email@test.com',
            ], ['bid-pdf-file-id'])->once()->andReturn($signRequest);
        });

        SendBidDocumentToSign::dispatch($application);

        $application->refresh();

        $this->assertSame($signRequest->id, $application->bid->document_id);
        $this->assertNull($signRequest->url);

        $this->assertSame((string) $application->bid->document_sent_at, Date::now()->toDateTimeString());
    }

    /** @test */
    public function it_will_error_if_there_is_no_box_folder_attached_to_application()
    {
        $this->expectException(SendBoxSignFailed::class);

        $application = Models\Application::factory()->owned()->consumerIndividual()->create();
        $application->bid()->save(
            Bid::factory()->make()
        );
        $application->box->update([
            'folder' => null,
        ]);

        SendBidDocumentToSign::dispatch($application);
    }

    /** @test */
    public function it_will_throw_an_error_if_app_has_no_owner()
    {
        $this->expectException(SendBoxSignFailed::class);

        $application = Models\Application::factory()->consumerIndividual()->create();

        $this->assertNull($application->owner);

        SendBidDocumentToSign::dispatch($application);
    }

    /** @test */
    public function it_will_throw_an_error_if_app_has_no_document()
    {
        $this->expectException(SendBoxSignFailed::class);

        $application = Models\Application::factory()->owned()->consumerIndividual()->create();
        $application->bid()->save(
            Bid::factory()->make()
        );

        Storage::assertDirectoryEmpty("files/bids/{$application->guid}");

        SendBidDocumentToSign::dispatch($application);
    }

    /** @test */
    public function it_will_throw_an_error_if_there_are_no_valid_recipients()
    {
        $this->expectException(SendBoxSignFailed::class);

        $application = Models\Application::factory()
            ->consumerIndividual()
            ->for(User::factory([
                'email' => 'invalid.email',
            ]), 'owner')
            ->has(Bid::factory())
            ->has(Models\Box::factory())
            ->create();

        $application->people()->update(['email' => 'invalid.borrower']);

        SendBidDocumentToSign::dispatch($application);
    }
}
