<?php

declare(strict_types=1);

use App\DataTransferObjects\Kyc\SearchResult;
use App\Nodifi\SimpleKyc\Verify\Resources\SearchMatch;
use Tests\TestCase;

uses(TestCase::class)
    ->group('SimpleKyc');

it('maps a kyc provider results to kyc search result', function () {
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

    expect($kycResult->toArray())->toMatchSnapshot();
    expect($providerResult->toArray())->toMatchSnapshot();
});
