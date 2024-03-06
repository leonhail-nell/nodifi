<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Application\CommercialEnquiry;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can have many alternative lenders', function (): void {
    $enquiry = CommercialEnquiry::factory()
        ->hasAlternativeLenders(3)
        ->create();

    expect($enquiry->alternativeLenders->count())->toBe(3);
});

it('will return a combined collection of lenders if unknown lenders provided', function (): void {
    $enquiry = CommercialEnquiry::factory()
        ->hasAlternativeLenders(3)
        ->withOtherLenders()
        ->create();

    expect($enquiry->all_other_lenders->count())->toBe(4);
});
