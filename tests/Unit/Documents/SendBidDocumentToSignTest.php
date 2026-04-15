<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Box\DataTransferObjects\SignRequest;
use App\Documents\Exceptions\SendBoxSignFailed;
use App\Documents\Jobs\SendBidDocumentToSign;
use App\Models\Application\Application;
use App\Models\Application as Models;
use App\Models\Application\Bid;
use App\User;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    WithFaker::class,
);

it('sends bid pdf to sign by the applicant and broker', function () {
    $this->freezeTime();

    /** @var Application */
    $application = Application::factory([
        'guid' => 'test-guid',
    ])->owned()->consumerIndividual()->create();

    $application->bid()->save(
        Bid::factory()->make([
            'updated_at' => '2023-10-09 10:46:10',
        ])
    );

    $application->bid()->update([
        'file_url' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
    ]);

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

    $this->mock(Box::class, function (MockInterface $mock) use ($signRequest, $application) {
        $mock->shouldReceive('uploadFromStorage')
            ->withSomeOfArgs(
                "files/bids/{$application->guid}/{$application->bid->bid_filename}"
            )
            ->once()
            ->andReturn(new File([
                'id' => 'bid-pdf-file-id',
                'name' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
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

    $application->refresh();

    $this->assertSame($signRequest->id, $application->bid->document_id);
    $this->assertNull($signRequest->url);

    $this->assertSame((string) $application->bid->document_sent_at, Date::now()->toDateTimeString());
});

it('will error if there is no box folder attached to application', function () {
    $this->expectException(SendBoxSignFailed::class);

    $application = Application::factory()->owned()->consumerIndividual()->create();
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

    $application = Application::factory()->consumerIndividual()->create();

    $this->assertNull($application->owner);

    SendBidDocumentToSign::dispatch($application);
});

it('will throw an error if app has no document', function () {
    $this->expectException(SendBoxSignFailed::class);

    $application = Application::factory()->owned()->consumerIndividual()->create();
    $application->bid()->save(
        Bid::factory()->make()
    );

    Storage::assertDirectoryEmpty("files/bids/{$application->guid}");

    SendBidDocumentToSign::dispatch($application);
});

it('will throw an error if app has no bid', function () {
    $this->expectException(SendBoxSignFailed::class);

    $application = Application::factory()->owned()->consumerIndividual()->create();

    SendBidDocumentToSign::dispatch($application);
});

it('will throw an error if there are no valid recipients', function () {
    $this->expectException(SendBoxSignFailed::class);

    $application = Application::factory()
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

    $application = Application::factory()
        ->for(User::factory([
            'email' => 'invalid.owner.email',
        ]), 'owner')
        ->has(Models\Loan::factory())
        ->has(Bid::factory())
        ->has(Models\Box::factory())
        ->create();

    SendBidDocumentToSign::dispatch($application);
});

it('sends the bid document to unique emails', function () {
    Storage::fake();
    Date::setTestNow('2025-01-01 00:00:00');

    /** @var Application */
    $application = Application::factory([
        'guid' => 'test-guid',
    ])->owned()->consumerJoint()->create();

    $application->bid()->save(
        Bid::factory()->make([
            'updated_at' => '2023-10-09 10:46:10',
        ])
    );

    $application->bid()->update([
        'file_url' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
    ]);

    $application->primaryApplicant()->update([
        'first_name' => 'Bid Document',
        'last_name' => 'BoxSignTest',
        'email' => 'owner.email@test.com',
    ]);

    $application->secondaryPerson()->update([
        'first_name' => 'Bid Document',
        'last_name' => 'BoxSignTest',
        'email' => 'owner.email@test.com',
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

    $this->mock(Box::class, function (MockInterface $mock) use ($signRequest, $application) {
        $mock
            ->shouldReceive('uploadFromStorage')->withSomeOfArgs(
                "files/bids/{$application->guid}/{$application->bid->bid_filename}"
            )
            ->once()
            ->andReturn(new File([
                'id' => 'bid-pdf-file-id',
                'name' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
            ]));

        $mock
            ->shouldReceive('createSignRequest')
            ->withSomeOfArgs([
                'owner.email@test.com',
            ], [
                'bid-pdf-file-id',
            ])
            ->once()
            ->andReturn($signRequest);
    });

    SendBidDocumentToSign::dispatch($application);
});

it('does not send the bid document to empty emails', function () {
    Storage::fake();
    Date::setTestNow('2025-01-01 00:00:00');

    /** @var Application */
    $application = Application::factory([
        'guid' => 'test-guid',
    ])->owned()->consumerJoint()->create();

    $application->bid()->save(
        Bid::factory()->make([
            'updated_at' => '2023-10-09 10:46:10',
        ])
    );

    $application->bid()->update([
        'file_url' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
    ]);

    $application->primaryApplicant()->update([
        'first_name' => 'Bid Document',
        'last_name' => 'BoxSignTest',
        'email' => '',
    ]);

    $application->secondaryPerson()->update([
        'first_name' => 'Bid Document',
        'last_name' => 'BoxSignTest',
        'email' => null,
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

    $this->mock(Box::class, function (MockInterface $mock) use ($signRequest, $application) {
        $mock
            ->shouldReceive('uploadFromStorage')->withSomeOfArgs(
                "files/bids/{$application->guid}/{$application->bid->bid_filename}"
            )
            ->once()
            ->andReturn(new File([
                'id' => 'bid-pdf-file-id',
                'name' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
            ]));

        $mock
            ->shouldReceive('createSignRequest')
            ->withSomeOfArgs([
                'owner.email@test.com',
            ], [
                'bid-pdf-file-id',
            ])
            ->once()
            ->andReturn($signRequest);
    });

    SendBidDocumentToSign::dispatch($application);
});

it('handles a lack of applicants', function () {
    Storage::fake();
    Date::setTestNow('2025-01-01 00:00:00');

    /** @var Application */
    $application = Application::factory([
        'guid' => 'test-guid',
    ])->owned()->consumerJoint()->create();

    $application->bid()->save(
        Bid::factory()->make([
            'updated_at' => '2023-10-09 10:46:10',
        ])
    );

    $application->bid()->update([
        'file_url' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
    ]);

    $application->primaryApplicant()->delete();

    $application->secondaryPerson()->delete();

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

    $this->mock(Box::class, function (MockInterface $mock) use ($signRequest, $application) {
        $mock
            ->shouldReceive('uploadFromStorage')->withSomeOfArgs(
                "files/bids/{$application->guid}/{$application->bid->bid_filename}"
            )
            ->once()
            ->andReturn(new File([
                'id' => 'bid-pdf-file-id',
                'name' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
            ]));

        $mock
            ->shouldReceive('createSignRequest')
            ->withSomeOfArgs([
                'owner.email@test.com',
            ], [
                'bid-pdf-file-id',
            ])
            ->once()
            ->andReturn($signRequest);
    });

    SendBidDocumentToSign::dispatch($application);
});

it('does not create a sign request if file is failed to upload to Box', function () {
    Storage::fake();

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory([
        'guid' => 'test-guid',
    ])->owned()->consumerJoint()->create();

    $application->bid()->save(
        Bid::factory()->make([
            'document_id' => null,
            'document_sent_at' => null,
        ])
    );

    $application->bid()->update([
        'file_url' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
    ]);

    Storage::putFileAs(
        "files/bids/{$application->guid}",
        UploadedFile::fake()->create($application->bid->bidFilename),
        $application->bid->bidFilename,
    );

    $this->mock(Box::class, function (MockInterface $mock) use ($application) {
        $mock
            ->shouldReceive('uploadFromStorage')->withSomeOfArgs(
                "files/bids/{$application->guid}/{$application->bid->bid_filename}"
            )
            ->once()
            ->andReturnNull();
    });

    expect($application->bid)
        ->document_id->toBeNull()
        ->document_sent_at->toBeNull();

    $this->expectException(SendBoxSignFailed::class);

    SendBidDocumentToSign::dispatch($application);
});

it('throws error if sign request is failed', function () {
    Storage::fake();

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory([
        'guid' => 'test-guid',
    ])->owned()->consumerJoint()->create();

    $application->bid()->save(
        Bid::factory()->make([
            'document_id' => null,
            'document_sent_at' => null,
        ])
    );

    $application->bid()->update([
        'file_url' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
    ]);

    $application->primaryApplicant()->update([
        'first_name' => 'Bid Document',
        'last_name' => 'BoxSignTest',
        'email' => 'owner.email@test.com',
    ]);

    $application->secondaryPerson()->update([
        'first_name' => 'Bid Document',
        'last_name' => 'BoxSignTest',
        'email' => 'owner.email@test.com',
    ]);

    $application->owner->update([
        'email' => 'owner.email@test.com',
    ]);

    Storage::putFileAs(
        "files/bids/{$application->guid}",
        UploadedFile::fake()->create($application->bid->bidFilename),
        $application->bid->bidFilename,
    );

    $this->mock(Box::class, function (MockInterface $mock) use ($application) {
        $mock
            ->shouldReceive('uploadFromStorage')->withSomeOfArgs(
                "files/bids/{$application->fresh()->guid}/{$application->bid->bid_filename}"
            )
            ->once()
            ->andReturn(new File([
                'id' => 'bid-pdf-file-id',
                'name' => "files/bids/{$application->guid}/{$application->bid->bid_filename}",
            ]));

        $mock
            ->shouldReceive('createSignRequest')
            ->withSomeOfArgs([
                'owner.email@test.com',
            ], [
                'bid-pdf-file-id',
            ])
            ->once()
            ->andReturnNull();
    });

    expect($application->bid)
        ->document_id->toBeNull()
        ->document_sent_at->toBeNull();

    $this->expectException(SendBoxSignFailed::class);

    SendBidDocumentToSign::dispatch($application);
});
