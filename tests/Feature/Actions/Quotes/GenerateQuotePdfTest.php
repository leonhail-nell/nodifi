<?php

declare(strict_types=1);

use App\Actions\Quotes\GenerateQuotePDF;
use App\Models\Application\QuoteSetting;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('fails with message id we encounter a missing lender name mapping', function () {
    app(GenerateQuotePDF::class)->__invoke(QuoteSetting::factory()->create()->id, ['foo']);
})->throws(InvalidArgumentException::class, 'Unknown lender quote algorithm `foo`.');
