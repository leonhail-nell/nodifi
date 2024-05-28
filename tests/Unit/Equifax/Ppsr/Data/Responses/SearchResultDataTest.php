<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\Responses\SearchResultData;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps the search response data correctly', function (
    string $filePath,
    ?string $searchNumber,
) {
    expect(SearchResultData::from(
        $this->xmlFixture("equifax/{$filePath}")
    ))
        ->searchNumber->toBe($searchNumber)
        ->searchCertificateNumber->toBe('8377059962370001')
        ->searchCertificateFile->not->toBeEmpty()
        ->searchCertificateFileName->toBe('Search Certificate_9_13030051.pdf');
})->with([
    'Search By Serial Number' => [
        'ppsr-serial-number-with-certificate-response',
        '837705996237',
    ],
    'Search By Registration Number' => [
        'ppsr-registration-number-with-certificate-response',
        '837705996237',
    ],
    'Obtain Search Certificate' => [
        'ppsr-obtain-search-cert-response',
        null,
    ],
    'Retrieve Search Certificate' => [
        'ppsr-retrieve-search-cert-response',
        null,
    ],
]);
