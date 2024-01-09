<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\PaymentDetails;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Consumer\PepperSeeder;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

beforeEach(function () {
    $this->seed(PepperSeeder::class);

    $this->application = Application::firstWhere('guid', PepperSeeder::APPLICATION_SECURED_PEPPER);
});

it('handles bsb', function () {
    $details = (new PaymentDetails([
        'bsb' => '123456',
    ]));

    expect($details->toArray()['bsb'])->toBe('123-456');
});

it('handles empty bsb', function () {
    $details = (new PaymentDetails([
        'bsb' => null,
    ]));

    expect($details->toArray()['bsb'])->toBe('');
});

it('handles incomplete bsb', function () {
    $details = (new PaymentDetails([
        'bsb' => '123',
    ]));

    expect($details->toArray()['bsb'])->toBe('');
});
