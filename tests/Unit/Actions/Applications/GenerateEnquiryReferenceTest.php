<?php

declare(strict_types=1);

use App\Actions\Applications\GenerateEnquiryReference;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(GenerateEnquiryReference::class, function () {
    it('generates a reference matching the APP-XX-#### format', function () {
        $reference = app(GenerateEnquiryReference::class)->__invoke();

        expect($reference)->toMatch('/^[ABCDEFGHJKLMNPQRSTUVWXYZ]{2}-[23456789]{4}$/');
    });

    it('generates references using only the unambiguous letter alphabet', function () {
        $reference = app(GenerateEnquiryReference::class)->__invoke();
        $letters = substr($reference, 0, 2);

        expect($letters)->toMatch('/^[ABCDEFGHJKLMNPQRSTUVWXYZ]{2}$/');
        expect($letters)->not->toMatch('/[IO]/');
    });

    it('generates references using only the unambiguous digit set', function () {
        $reference = app(GenerateEnquiryReference::class)->__invoke();
        $digits = substr($reference, 3, 4);

        expect($digits)->toMatch('/^[23456789]{4}$/');
        expect($digits)->not->toMatch('/[01]/');
    });

    it('retries on collision and returns a unique reference', function () {
        Application::factory()->consumerIndividual()->create([
            'enquiry_reference' => 'AB-2345',
        ]);

        // Generate many references - none should be null or duplicate the existing one
        $generated = collect(range(1, 20))->map(fn () => app(GenerateEnquiryReference::class)->__invoke());

        expect($generated->filter(fn ($ref) => $ref === 'AB-2345'))->toBeEmpty();
    });

    it('logs a warning when unable to generate unique enquiry reference', function () {
        Application::factory()->create(['enquiry_reference' => 'AB-2345']);

        $action = Mockery::mock(GenerateEnquiryReference::class)->makePartial();
        $action->shouldAllowMockingProtectedMethods();
        $action->allows('generate')->andReturn('AB-2345');

        Log::shouldReceive('warning')->once();

        expect($action->__invoke())->toBeNull();
    });

    it('will attempt to generate an enquiry reference multiple times', function () {
        Application::factory()->createMany([
            ['enquiry_reference' => 'AB-2222'],
            ['enquiry_reference' => 'AB-3333'],
            ['enquiry_reference' => 'AB-4444'],
            ['enquiry_reference' => 'AB-5555'],
        ]);

        $action = Mockery::mock(GenerateEnquiryReference::class)->makePartial();
        $action->shouldAllowMockingProtectedMethods();
        $action->expects('generate')->times(5)->andReturn(
            'AB-2222',
            'AB-3333',
            'AB-4444',
            'AB-5555',
            'CD-6789',
        );

        Log::shouldReceive('warning')->never();

        expect($action->__invoke())->toBe('CD-6789');
    });

    it('respects explicit max attempts', function () {
        Application::factory()->create(['enquiry_reference' => 'AB-2345']);

        $action = Mockery::mock(GenerateEnquiryReference::class)->makePartial();
        $action->shouldAllowMockingProtectedMethods();
        $action->expects('generate')->times(3)->andReturn('AB-2345');

        Log::shouldReceive('warning')->once();

        expect($action->__invoke(3))->toBeNull();
    });
});
