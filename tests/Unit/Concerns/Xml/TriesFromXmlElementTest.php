<?php

declare(strict_types=1);

use App\Concerns\Xml\TriesFromXmlElement;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Saloon\XmlWrangler\Data\Element;
use Tests\TestCase;

uses(TestCase::class, TriesFromXmlElement::class);

describe(class_basename(TriesFromXmlElement::class), function () {
    it('gets strings', function (array $content, string $key, ?string $expected) {
        expect($this->stringOrNull($content, $key))->toBe($expected);
    })->with([
        'missing key' => [
            [
                'some-key' => new Element(),
            ],
            'missing-key',
            null,
        ],
        'gets string content' => [
            [
                'some-key' => new Element('some-content'),
            ],
            'some-key',
            'some-content',
        ],
        'gets a string directly (for attributes)' => [
            [
                'some-attribute' => 'some-content',
            ],
            'some-attribute',
            'some-content',
        ],
    ]);

    it('gets dates', function (array $content, string $key, ?CarbonInterface $expected) {
        expect($this->dateOrNull($content, $key))->toEqual($expected);
    })->with([
        'missing key' => [
            [
                'some-key' => new Element(),
            ],
            'missing-key',
            null,
        ],
        'gets date content' => [
            [
                'some-key' => new Element('2014-03-01'),
            ],
            'some-key',
            Date::parse('2014-03-01'),
        ],
        'returns null when invalid date' => [
            [
                'some-key' => new Element('an invalid date'),
            ],
            'some-key',
            null,
        ],
    ]);

    it('gets elements', function (array $content, string $key, ?Element $expected) {
        expect($this->elementOrNull($content, $key))->toEqual($expected);
    })->with([
        'missing key' => [
            [
                'some-key' => new Element(),
            ],
            'missing-key',
            null,
        ],
        'gets element' => [
            [
                'some-key' => new Element('2014-03-01'),
            ],
            'some-key',
            new Element('2014-03-01'),
        ],
    ]);
});
