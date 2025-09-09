<?php

declare(strict_types=1);

namespace Tests\Unit\Rules;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Knowledge\Lender;
use App\Rules\BelongsToApplication;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(BelongsToApplication::class, function () {
    it('passes if entity is null', function () {
        $application = Application::factory()->create();

        $result = Validator::make(['input' => '123'], ['input' => new BelongsToApplication(
            Business::class,
            $application
        )])->passes();

        expect($result)->toBeTrue();
    });

    it('passes if entity is attached to application', function () {
        $application = Application::factory()->create();

        $result = Validator::make(['input' => Business::factory()->for($application)->create()->id], ['input' => new BelongsToApplication(
            Business::class,
            $application
        )])->passes();

        expect($result)->toBeTrue();
    });

    it('fails if entity is not attached to application', function () {
        $application = Application::factory()->create();

        $result = Validator::make(['input' => Business::factory()->for(Application::factory()->create())->create()->id], ['input' => new BelongsToApplication(
            Business::class,
            $application
        )])->passes();

        expect($result)->toBeFalse();
    });

    it('fails if entity has no application', function () {
        $application = Application::factory()->create();

        $result = Validator::make(['input' => Business::factory()->create()->id], ['input' => new BelongsToApplication(
            Business::class,
            $application
        )])->passes();

        expect($result)->toBeFalse();
    });

    it('explodes if the $class is not a model', function () {
        new BelongsToApplication(
            static::class,
            Application::factory()->make()
        );
    })->throws(RuntimeException::class);

    it('explodes if the $class is not a fam resource', function () {
        new BelongsToApplication(
            Lender::class,
            Application::factory()->make()
        );
    })->throws(RuntimeException::class);
});
