<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Document;

use Tests\TenantedTestCase;

class GetLendersControllerTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_all_lenders_except_other(): void
    {
        $response = $this
            ->getJson(
                route('api.v2.documents.lenders'),
                $this->authenticateAs($this->resolveActor('user')),
            )
            ->assertOk();

        $this->assertEmpty(collect($response->json())->first(fn ($l) => $l['slug'] === 'other'));
    }

    /** @test */
    public function it_authenticates_when_returning_lenders(): void
    {
        $this
            ->getJson(route('api.v2.documents.lenders'))
            ->assertUnauthorized();
    }
}
