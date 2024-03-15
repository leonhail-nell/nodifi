<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\Responses\ScoreData;
use App\Equifax\Enums\InterfaceScoreCard;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps a single score data response correctly', function () {
    $xml = $this->xmlFixture('equifax/one-comprehensive-score');

    $result = XmlToArray::convert(
        preg_replace("/>[\\s\r\n]*</", '><', $xml)
    )['soapenv:Envelope']['soapenv:Body'] ?? [];

    expect($scores = ScoreData::fromArray($result))
        ->toArray()->toMatchSnapshot()
        ->toHaveCount(1)
        ->and($scores[0])
        ->scoreCardId->toBe(InterfaceScoreCard::Comprehensive)
        ->riskOdd->toBe('1.21')
        ->score->toBe('228');
});

it('maps multiple score data response correctly', function () {
    $xml = $this->xmlFixture('equifax/multiple-score-responses');

    $result = XmlToArray::convert(
        preg_replace("/>[\\s\r\n]*</", '><', $xml)
    )['soapenv:Envelope']['soapenv:Body'] ?? [];

    expect($scores = ScoreData::fromArray($result))
        ->toArray()->toMatchSnapshot()
        ->toHaveCount(3)
        ->and($scores[0])
        ->scoreCardId->toBe(InterfaceScoreCard::Comprehensive)
        ->riskOdd->toBe('44.02')
        ->score->toBe('746')
        ->and($scores[1])
        ->scoreCardId->toBe(InterfaceScoreCard::Negative)
        ->riskOdd->toBe('44.02')
        ->score->toBe('746')
        ->and($scores[2])
        ->scoreCardId->toBe(InterfaceScoreCard::Veda)
        ->riskOdd->toBe('30.27')
        ->score->toBe('692');
});
