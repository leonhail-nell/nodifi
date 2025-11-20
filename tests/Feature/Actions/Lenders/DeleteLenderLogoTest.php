<?php

declare(strict_types=1);

use App\Actions\Lenders\DeleteLenderLogo;
use App\Models\Application\Lender;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('deletes a logo', function () {
    Storage::fake();

    $lender = Lender::factory()->create([
        'logo_url' => Storage::putFile('/', UploadedFile::fake()->create('test.png', 1024)),
    ]);

    $result = app(DeleteLenderLogo::class)->__invoke($lender);

    expect($result)->toBeTrue();

    expect($lender->refresh()->logo_url)->toBeNull();

    Storage::assertDirectoryEmpty('/');
});

it('handles a null logo path', function () {
    Storage::fake();

    $lender = Lender::factory()->create([
        'logo_url' => null,
    ]);

    $result = app(DeleteLenderLogo::class)->__invoke($lender);

    expect($result)->toBeTrue();

    expect($lender->refresh()->logo_url)->toBeNull();
});

it('handles an empty logo path', function () {
    Storage::fake();

    $lender = Lender::factory()->create([
        'logo_url' => '',
    ]);

    $result = app(DeleteLenderLogo::class)->__invoke($lender);

    expect($result)->toBeTrue();

    expect($lender->refresh()->logo_url)->toBe('');
});

it('handles a missing logo path', function () {
    Storage::fake();

    $lender = Lender::factory()->create([
        'logo_url' => 'does/not/exist.png',
    ]);

    $result = app(DeleteLenderLogo::class)->__invoke($lender);

    expect($result)->toBeTrue();

    expect($lender->refresh()->logo_url)->toBeNull();
});

it('handles a file error', function () {
    Storage::fake();

    Storage::shouldReceive('delete')->andReturn(false);

    $lender = Lender::factory()->create([
        'logo_url' => 'test.png',
    ]);

    $result = app(DeleteLenderLogo::class)->__invoke($lender);

    expect($result)->toBeFalse();

    expect($lender->refresh()->logo_url)->toBe('test.png');
});
