<?php

declare(strict_types=1);

use App\Documents\DataTransferObjects\ApplicationForBusiness\ConfigData;
use App\Enablement\Http\Requests\PrintApplicationForBusinessRequest;
use Tests\TestCase;

uses(TestCase::class);

it('can construct from a request payload with falsey parameters', function () {
    $request = PrintApplicationForBusinessRequest::create('/', 'POST', [
        'applicationSummary' => false,
        'securities' => false,
        'references' => false,
        'structures' => [
            [
                'id' => '1234',
            ],
        ],
        'businesses' => [
            [
                'id' => '5678',
                'income' => false,
                'assetsAndLiabilities' => false,
            ],
        ],
        'people' => [
            [
                'id' => '9012',
                'creditDetails' => false,
                'addressHistory' => false,
                'income' => false,
                'assetsAndLiabilities' => false,
                'expenses' => false,
            ],
        ],
    ]);

    expect(ConfigData::fromRequest($request))
        ->applicationSummary->toBeFalse()
        ->securities->toBeFalse()
        ->references->toBeFalse()
        ->structures->toHaveCount(1)
        ->structures->get(0)->id->toBe('1234')
        ->businesses->toHaveCount(1)
        ->businesses->get(0)->id->toBe('5678')
        ->businesses->get(0)->income->toBeFalse()
        ->businesses->get(0)->assetsAndLiabilities->toBeFalse()
        ->people->toHaveCount(1)
        ->people->get(0)->id->toBe('9012')
        ->people->get(0)->creditDetails->toBeFalse()
        ->people->get(0)->addressHistory->toBeFalse()
        ->people->get(0)->income->toBeFalse()
        ->people->get(0)->assetsAndLiabilities->toBeFalse()
        ->people->get(0)->expenses->toBeFalse();
});

it('can construct from a request payload with truthey parameters', function () {
    $request = PrintApplicationForBusinessRequest::create('/', 'POST', [
        'applicationSummary' => true,
        'securities' => true,
        'references' => true,
        'structures' => [
            [
                'id' => '1234',
            ],
        ],
        'businesses' => [
            [
                'id' => '5678',
                'income' => true,
                'assetsAndLiabilities' => true,
            ],
        ],
        'people' => [
            [
                'id' => '9012',
                'creditDetails' => true,
                'addressHistory' => true,
                'income' => true,
                'assetsAndLiabilities' => true,
                'expenses' => true,
            ],
        ],
    ]);

    expect(ConfigData::fromRequest($request))
        ->applicationSummary->toBeTrue()
        ->securities->toBeTrue()
        ->references->toBeTrue()
        ->structures->toHaveCount(1)
        ->structures->get(0)->id->toBe('1234')
        ->businesses->toHaveCount(1)
        ->businesses->get(0)->id->toBe('5678')
        ->businesses->get(0)->income->toBeTrue()
        ->businesses->get(0)->assetsAndLiabilities->toBeTrue()
        ->people->toHaveCount(1)
        ->people->get(0)->id->toBe('9012')
        ->people->get(0)->creditDetails->toBeTrue()
        ->people->get(0)->addressHistory->toBeTrue()
        ->people->get(0)->income->toBeTrue()
        ->people->get(0)->assetsAndLiabilities->toBeTrue()
        ->people->get(0)->expenses->toBeTrue();
});
