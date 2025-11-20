<?php

declare(strict_types=1);

use App\Actions\Lenders\UploadLenderLogo;
use App\Models\Application\Lender;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('uploads and saves the logo path', function () {
    Storage::fake();

    $lender = Lender::factory()->create();

    $result = app(UploadLenderLogo::class)->__invoke(
        UploadedFile::fake()->create('test.png', 512),
        $lender,
    );

    expect($lender->refresh()->logo_url)
        ->toBe($result)
        ->toContain("lenders/{$lender->id}/logos/");

    Storage::assertExists($result);
});

it('does not save the logo path if the upload fails', function () {
    Storage::fake();

    $lender = Lender::factory()->create([
        'logo_url' => $url = Storage::putFile('/', UploadedFile::fake()->create('test1.png', 512)),
    ]);

    Storage::shouldReceive('putFile')
        ->andReturn(false);

    $result = app(UploadLenderLogo::class)->__invoke(
        UploadedFile::fake()->create('test.png', 512),
        $lender,
    );

    expect($result)->toBe(false);

    expect($lender->refresh()->logo_url)->toBe($url);
});

it('saves the logo path even if the deletion fails', function () {
    Storage::fake();

    $lender = Lender::factory()->create([
        'logo_url' => Storage::putFile('/', UploadedFile::fake()->create('test1.png', 512)),
    ]);

    Storage::shouldReceive('delete')
        ->andReturn(false);

    Storage::shouldReceive('putFile')
        ->andReturn('foo/bar.png');

    $result = app(UploadLenderLogo::class)->__invoke(
        UploadedFile::fake()->create('test.png', 512),
        $lender,
    );

    expect($result)->toBe('foo/bar.png');

    expect($lender->refresh()->logo_url)->toBe($result);
});

it('deletes the old logo', function () {
    Storage::fake();

    $lender = Lender::factory()->create([
        'logo_url' => Storage::putFile('/', UploadedFile::fake()->create('test1.png', 512)),
    ]);

    app(UploadLenderLogo::class)->__invoke(
        UploadedFile::fake()->create('test.png', 512),
        $lender,
    );

    Storage::assertCount("lenders/{$lender->id}/logos", 1);
});
