<?php

use App\BankStatements\Data\BankStatementsPayload\DecisionMetric;
use App\BankStatements\Data\BankStatementsPayload\KeyValue;
use App\BankStatements\Data\BankStatementsPayload\Payload;
use App\BankStatements\Enums\DecisionMetricType;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(TestCase::class, HasPayloads::class);

it('serialises from expected payload', function () {
    $fixture = test()->fixture('bank-statements/lmaa-lee-testing-bank-of-statements');

    expect(Payload::fromPayload($fixture))
        ->reference->toBe('LMAA-LeeTesting')
        ->decisionMetrics->toHaveCount(15)
        ->decisionMetrics->get(1)->id->toBe('AV003')
        ->decisionMetrics->get(1)->name->toBe('Monthly Discretionary Spending Total')
        ->decisionMetrics->get(1)->descriptor->toBe('')
        ->decisionMetrics->get(1)->type->toBe(DecisionMetricType::Money)
        ->decisionMetrics->get(1)->value->toBe('1289.87')
        ->decisionMetrics->get(10)->id->toBe('DM003')
        ->decisionMetrics->get(10)->name->toBe('Centrelink as a Percentage of Total Income')
        ->decisionMetrics->get(10)->descriptor->toBe('')
        ->decisionMetrics->get(10)->type->toBe(DecisionMetricType::Percentage)
        ->decisionMetrics->get(10)->value->toBe('76.45');
});

it('returns a decision metric as money', function (DecisionMetricType $type, mixed $value, float $expected) {
    $asMoney = DecisionMetric::fromPayloadDecisionMetric([
        'id' => '',
        'name' => '',
        'descriptor' => '',
        'type' => $type->value,
        'value' => $value,
    ])->asMoney()->toFloat();

    expect($asMoney)->toBe($expected);
})->with([
    'money type and float value' => [
        'type' => DecisionMetricType::Money,
        'value' => 123.4489,
        'expected' => 123.45,
    ],
    'money type and string value' => [
        'type' => DecisionMetricType::Money,
        'value' => '123.45',
        'expected' => 123.45,
    ],
    'money type and int value' => [
        'type' => DecisionMetricType::Money,
        'value' => 123,
        'expected' => 123.0,
    ],
    'money type and null value' => [
        'type' => DecisionMetricType::Money,
        'value' => null,
        'expected' => 0.0,
    ],
    'money type and array value' => [
        'type' => DecisionMetricType::Money,
        'value' => ['foo' => 'bar'],
        'expected' => 0.0,
    ],
    'type that is not money' => [
        'type' => DecisionMetricType::String,
        'value' => '111.11',
        'expected' => 0.0,
    ],
]);

it('returns a decision metric as a percentage', function (DecisionMetricType $type, mixed $value, float $expected) {
    $asPercentage = DecisionMetric::fromPayloadDecisionMetric([
        'id' => '',
        'name' => '',
        'descriptor' => '',
        'type' => $type->value,
        'value' => $value,
    ])->asPercentage()->toFloat();

    expect($asPercentage)->toBe($expected);
})->with([
    'percentage type and float value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => 123.45,
        'expected' => 123.45,
    ],
    'percentage type and string value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => '123.45',
        'expected' => 123.45,
    ],
    'money type and int value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => 123,
        'expected' => 123.0,
    ],
    'money type and null value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => null,
        'expected' => 0.0,
    ],
    'money type and array value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => ['foo' => 'bar'],
        'expected' => 0.0,
    ],
    'type that is not a percentage' => [
        'type' => DecisionMetricType::String,
        'value' => '111.11',
        'expected' => 0.0,
    ],
]);

it('returns a decision metric as a string', function (DecisionMetricType $type, mixed $value, string $expected) {
    $asString = DecisionMetric::fromPayloadDecisionMetric([
        'id' => '',
        'name' => '',
        'descriptor' => '',
        'type' => $type->value,
        'value' => $value,
    ])->asString();

    expect($asString)->toBe($expected);
})->with([
    'float value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => 123.45,
        'expected' => '123.45',
    ],
    'string value' => [
        'type' => DecisionMetricType::String,
        'value' => 'foobar',
        'expected' => 'foobar',
    ],
    'string type with a non-string value' => [
        'type' => DecisionMetricType::String,
        'value' => 44.55,
        'expected' => '44.55',
    ],
    'int value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => 123,
        'expected' => '123',
    ],
    'null value' => [
        'type' => DecisionMetricType::Data,
        'value' => null,
        'expected' => '',
    ],
    'array value' => [
        'type' => DecisionMetricType::Data,
        'value' => ['foo' => 'bar'],
        'expected' => '',
    ],
]);

it('returns a decision metric as a number', function (DecisionMetricType $type, mixed $value, float $expected) {
    $asFloat = DecisionMetric::fromPayloadDecisionMetric([
        'id' => '',
        'name' => '',
        'descriptor' => '',
        'type' => $type->value,
        'value' => $value,
    ])->asFloat();

    expect($asFloat)->toBe($expected);
})->with([
    'float value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => 123.45,
        'expected' => 123.45,
    ],
    'string value' => [
        'type' => DecisionMetricType::String,
        'value' => 'foobar',
        'expected' => 0.0,
    ],
    'string type with a non-string value' => [
        'type' => DecisionMetricType::String,
        'value' => 44.55,
        'expected' => 44.55,
    ],
    'int value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => 123,
        'expected' => 123.0,
    ],
    'null value' => [
        'type' => DecisionMetricType::Data,
        'value' => null,
        'expected' => 0.0,
    ],
    'array value' => [
        'type' => DecisionMetricType::Data,
        'value' => ['foo' => 'bar'],
        'expected' => 0.0,
    ],
]);

it('returns a decision metric as an array', function () {
    $asArray = DecisionMetric::fromPayloadDecisionMetric([
        'id' => '',
        'name' => '',
        'descriptor' => '',
        'type' => DecisionMetricType::Data->value,
        'value' => [
            'Month 1' => 2,
            'Month 2' => 3,
            'Month 3' => 4,
        ],
    ])->asKeyValuePairs();

    expect($asArray)
        ->toContainOnlyInstancesOf(KeyValue::class)
        ->{0}->key->toBe('Month 1')
        ->{0}->value->toBe(2)
        ->{1}->key->toBe('Month 2')
        ->{1}->value->toBe(3)
        ->{2}->key->toBe('Month 3')
        ->{2}->value->toBe(4);
});

it('returns a decision metric as an array for other values', function (DecisionMetricType $type, mixed $value, array $expected) {
    $asArray = DecisionMetric::fromPayloadDecisionMetric([
        'id' => '',
        'name' => '',
        'descriptor' => '',
        'type' => $type->value,
        'value' => $value,
    ])->asKeyValuePairs();

    expect($asArray)->toBe($expected);
})->with([
    'float value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => 123.45,
        'expected' => [],
    ],
    'string value' => [
        'type' => DecisionMetricType::String,
        'value' => 'foobar',
        'expected' => [],
    ],
    'string type with a non-string value' => [
        'type' => DecisionMetricType::String,
        'value' => 44.55,
        'expected' => [],
    ],
    'int value' => [
        'type' => DecisionMetricType::Percentage,
        'value' => 123,
        'expected' => [],
    ],
    'null value' => [
        'type' => DecisionMetricType::Data,
        'value' => null,
        'expected' => [],
    ],
]);
