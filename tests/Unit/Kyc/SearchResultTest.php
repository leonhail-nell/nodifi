<?php

namespace Tests\Unit\Kyc;

use App\DataTransferObjects\Kyc\SearchResult;
use App\Nodifi\SimpleKyc\Verify\Resources\SearchMatch;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class SearchResultTest extends TestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_maps_a_kyc_provider_results_to_kyc_search_result()
    {
        $match = new SearchMatch([
            'matchRank' => 0.00,
            'entityName' => 'Loan Market Asset Finance',
            'entityType' => 'Australian Private Company',
            'bn' => '89 105 230 019',
            'cn' => '105 230 019',
            'searchId' => '1111-4444-2222-3333',
            'status' => [
                'type' => 'ABR',
                'value' => 'Active',
            ],
        ]);

        $kycResult = SearchResult::fromSimpleKyc($match);
        $providerResult = SearchResult::fromProvider($match);

        $this->assertInstanceOf(SearchResult::class, $kycResult);
        $this->assertInstanceOf(SearchResult::class, $providerResult);

        $this->assertSame('1111-4444-2222-3333', $kycResult->id);
        $this->assertSame('Loan Market Asset Finance', $kycResult->entity->name);
        $this->assertSame('Australian Private Company', $kycResult->entity->type);
        $this->assertSame('89105230019', $kycResult->abn);
        $this->assertSame('105230019', $kycResult->acn);
        $this->assertSame('SimpleKYC', $kycResult->source->value);
        $this->assertSame('ABR', $kycResult->status->source);
        $this->assertSame('Active', $kycResult->status->value);

        $this->assertMatchesJsonSnapshot($kycResult->toArray());
        $this->assertMatchesJsonSnapshot($providerResult->toArray());
    }
}
