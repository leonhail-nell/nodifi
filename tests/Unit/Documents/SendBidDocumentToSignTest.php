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

uses(
    TenantedTestCase::class,
    WithFaker::class,
    MocksSnowflakes::class,
);

it('sends bid pdf to sign by the applicant and broker', function () {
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
        id: $this->faker->uuid(),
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
});

it('will error if there is no box folder attached to application', function () {
    $this->expectException(SendBoxSignFailed::class);

    $application = Models\Application::factory()->owned()->consumerIndividual()->create();
    $application->bid()->save(
        Bid::factory()->make()
    );
    $application->box?->update([
        'folder' => null,
    ]);

    SendBidDocumentToSign::dispatch($application);
});

it('will throw an error if app has no owner', function () {
    $this->expectException(SendBoxSignFailed::class);

    $application = Models\Application::factory()->consumerIndividual()->create();

    $this->assertNull($application->owner);

    SendBidDocumentToSign::dispatch($application);
});

it('will throw an error if app has no document', function () {
    $this->expectException(SendBoxSignFailed::class);

    $application = Models\Application::factory()->owned()->consumerIndividual()->create();
    $application->bid()->save(
        Bid::factory()->make()
    );

    Storage::assertDirectoryEmpty("files/bids/{$application->guid}");

    SendBidDocumentToSign::dispatch($application);
});

it('will throw an error if there are no valid recipients', function () {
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
});

it('will throw an error if first recipient as owner is missing', function () {
    $this->expectException(SendBoxSignFailed::class);

    $application = Models\Application::factory()
        ->for(User::factory([
            'email' => 'invalid.owner.email',
        ]), 'owner')
        ->has(Models\Loan::factory())
        ->has(Bid::factory())
        ->has(Models\Box::factory())
        ->create();

    SendBidDocumentToSign::dispatch($application);
});

it('retrieves the correct bid document if many have been sent', function () {
    Storage::fake();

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
        id: $this->faker->uuid(),
        url: null,
        status: 'successful'
    );

    Storage::putFileAs(
        "files/bids/{$application->guid}",
        UploadedFile::fake()->create($application->bid->bidFilename),
        'Game Plan-B Name-20250826120634.pdf',
    );

    Storage::putFileAs(
        "files/bids/{$application->guid}",
        UploadedFile::fake()->create($application->bid->bidFilename),
        'Game Plan-A Name-20250827095318.pdf',
    );

    $this->mock(Box::class, function (MockInterface $mock) use ($signRequest, $application) {
        $mock
            ->shouldReceive('uploadFromStorage')
            ->withSomeOfArgs("files/bids/{$application->guid}/Game Plan-A Name-20250827095318.pdf")
            ->once()
            ->andReturn(new File([
                'id' => 'bid-pdf-file-id',
                'name' => 'Game Plan-B Name-20250827095318.pdf',
            ]));

        $mock
            ->shouldReceive('createSignRequest')
            ->withSomeOfArgs([
                'owner.email@test.com',
                'applicant.email@test.com',
            ], [
                'bid-pdf-file-id',
            ])
            ->once()
            ->andReturn($signRequest);
    });

    SendBidDocumentToSign::dispatch($application);
});
