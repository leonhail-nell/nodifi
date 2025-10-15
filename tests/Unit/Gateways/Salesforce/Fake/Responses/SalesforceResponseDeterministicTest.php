<?php

declare(strict_types=1);

use App\Gateways\Salesforce\Fake\Responses\ContactMultipleResponse;
use App\Gateways\Salesforce\Fake\Responses\ContactSingleResponse;
use Faker\Factory;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

it('contact single response is deterministic', function () {
    $faker = Factory::create();
    $faker->seed(12345);

    $data1 = (new ContactSingleResponse($faker))->data();

    // Reset faker with same seed
    $faker->seed(12345);
    $data2 = (new ContactSingleResponse($faker))->data();

    expect($data1)
        ->records->{0}->Id->toBe($data2['records'][0]['Id'])
        ->records->{0}->{'MyCRMID__c'}->toBe($data2['records'][0]['MyCRMID__c'])
        ->records->{0}->{'NodifiID__c'}->toBe($data2['records'][0]['NodifiID__c']);
});

it('contact multiple response is deterministic', function () {
    $faker1 = Factory::create();
    $faker1->seed(12345);
    $data1 = (new ContactMultipleResponse($faker1, count: 3))->data();

    $faker2 = Factory::create();
    $faker2->seed(12345);
    $data2 = (new ContactMultipleResponse($faker2, count: 3))->data();

    expect($data1)->toBe($data2);
    expect($data1['records'])->toHaveCount(3);
    expect($data2['records'])->toHaveCount(3);

    // Check that each record is deterministic
    for ($i = 0; $i < 3; $i++) {
        expect($data1['records'][$i])
            ->Id->toBe($data2['records'][$i]['Id'])
            ->{'MyCRMID__c'}->toBe($data2['records'][$i]['MyCRMID__c'])
            ->{'NodifiID__c'}->toBe($data2['records'][$i]['NodifiID__c']);
    }
});

it('different counts produce different data', function () {
    $faker1 = Factory::create();
    $faker1->seed(12345);
    $data2 = (new ContactMultipleResponse($faker1, count: 2))->data();

    $faker2 = Factory::create();
    $faker2->seed(12345);
    $data3 = (new ContactMultipleResponse($faker2, count: 3))->data();

    expect($data2['records'])->toHaveCount(2);
    expect($data3['records'])->toHaveCount(3);

    // Different counts should produce different first record data due to different seeds
    expect($data2['records'][0]['Id'])->not->toBe($data3['records'][0]['Id']);
});
