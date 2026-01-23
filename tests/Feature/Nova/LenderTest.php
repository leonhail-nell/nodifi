<?php

declare(strict_types=1);

use App\Models\Application\Lender as LenderModel;
use App\Nova\Resources\Tenant\Lender;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

uses(TenantedTestCase::class);

describe(Lender::class, function () {
    it('generates a slug automatically when creating a lender in Nova', function () {
        $this->actingAs($this->resolveActor('admin'));

        postJson('/nova-api/lenders', [
            'name' => 'Lender Name',
            'slug' => 'lender-name',
            'business_name' => 'Lender Business Name',
            'website_url' => 'https://lendername.com.au',
        ])->assertStatus(201)
            ->tap(fn (TestResponse $response) => expect($lender = LenderModel::find($response->json('id')))
                ->not->toBeNull()
                ->and($lender->name)->toBe('Lender Name')
                ->and($lender->slug)->toBe('lender-name')
            );
    });

    it('does not overwrite the slug when updating a lender in Nova', function () {
        $this->actingAs($this->resolveActor('admin'));

        $lender = LenderModel::factory()->create([
            'name' => 'Original Lender',
            'slug' => 'original-lender',
            'business_name' => 'Vianca Lending Service Pty Ltd',
            'website_url' => 'https://viancalendingservice.com.au',
        ]);

        putJson("/nova-api/lenders/{$lender->id}", [
            'name' => 'Update Lender Name',
            'business_name' => 'Vianca Lending Service Pty Ltd',
            'website_url' => 'https://viancalendingservice.com.au',
        ])->assertStatus(200);

        expect($lender->refresh())
            ->name->toBe('Update Lender Name')
            ->slug->toBe('original-lender');
    });
});
