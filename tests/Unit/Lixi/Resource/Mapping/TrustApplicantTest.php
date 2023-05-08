<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;
use Illuminate\Support\Arr;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class TrustApplicantTest extends Mapping
{
    /** @test */
    public function it_correctly_maps_a_trust_applicant(): void
    {
        $applicant = new TrustApplicant($this->fixture('trust-applicant'));

        $this->assertSame([
            'kind_id' => '5-4',
            'abn_number' => null,
            'business_legal_name' => 'Not Trading Trust',
            'registered_business_name' => 'Trading Trust',
            'business_phone_number' => '0400000000',
        ], $applicant->toNodifi());
    }

    /** @test */
    public function it_maps_business_name_to_legal_name_if_trust_name_is_missing(): void
    {
        $fixture = tap($this->fixture('trust-applicant'), function (&$fixture) {
            Arr::forget($fixture, '@TrustName');
        });

        $applicant = new TrustApplicant($fixture);

        Assert::assertArraySubset([
            'business_legal_name' => 'Trading Trust',
            'registered_business_name' => 'Trading Trust',
        ], $applicant->toNodifi());
    }
}
