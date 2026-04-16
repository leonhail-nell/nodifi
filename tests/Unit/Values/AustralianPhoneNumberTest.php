<?php

declare(strict_types=1);

use App\Models\Model;
use App\Values\AustralianPhoneNumber;
use Tests\TestCase;

uses(TestCase::class);

it('validates invalid phone numbers', function (string $value) {
    expect(AustralianPhoneNumber::make($value))
        ->isValid()->toBeFalse()
        ->value()->toBe('')
        ->formatted()->toBe($value);
})->with('invalidNumbers');

it('validates valid phone numbers', function (string $input, string $value, $formatted) {
    expect(AustralianPhoneNumber::make($input))
        ->isValid()->toBeTrue()
        ->value()->toBe($value)
        ->formatted()->toBe($formatted);
})->with('validNumbers');

it('handles casting empty phone number', function (?string $phone) {
    $class = new class(['phone' => $phone]) extends Model
    {
        protected $guarded = [];

        protected function casts(): array
        {
            return [
                'phone' => AustralianPhoneNumber::class,
            ];
        }
    };
})->throwsNoExceptions()->with([
    'empty' => [''],
    'null' => [null],
    'empty-like' => ['     '],
]);

it('handles casting an invalid phone number', function (string $phone) {
    $class = new class(['phone' => AustralianPhoneNumber::make($phone)]) extends Model
    {
        protected $guarded = [];

        protected function casts(): array
        {
            return [
                'phone' => AustralianPhoneNumber::class,
            ];
        }
    };
})->throwsNoExceptions()->with('invalidNumbers');

dataset('invalidNumbers', [
    'letters' => ['asdf'],
    'too short' => ['1234'],
    'symbols' => ['-=-='],
    'masked' => ['xxxxxxxxxx'],
]);

dataset('validNumbers', [
    // Standard landlines.
    'ACT number' => ['0298765432', '0298765432', '02 9876 5432'],
    'ACT Number - spaces' => ['02 9876 5432', '0298765432', '02 9876 5432'],
    'ACT number - hyphens' => ['02-9876-5432', '0298765432', '02 9876 5432'],
    'NSW number' => ['0298765432', '0298765432', '02 9876 5432'],
    'NSW Number - spaces' => ['02 9876 5432', '0298765432', '02 9876 5432'],
    'NSW number - hyphens' => ['02-9876-5432', '0298765432', '02 9876 5432'],
    'NT number' => ['0898765432', '0898765432', '08 9876 5432'],
    'NT Number - spaces' => ['08 9876 5432', '0898765432', '08 9876 5432'],
    'NT number - hyphens' => ['08-9876-5432', '0898765432', '08 9876 5432'],
    'SA number' => ['0898765432', '0898765432', '08 9876 5432'],
    'SA Number - spaces' => ['08 9876 5432', '0898765432', '08 9876 5432'],
    'SA number - hyphens' => ['08-9876-5432', '0898765432', '08 9876 5432'],
    'TAS number' => ['0398765432', '0398765432', '03 9876 5432'],
    'TAS Number - spaces' => ['03 9876 5432', '0398765432', '03 9876 5432'],
    'TAS number - hyphens' => ['03-9876-5432', '0398765432', '03 9876 5432'],
    'VIC number' => ['0398765432', '0398765432', '03 9876 5432'],
    'VIC Number - spaces' => ['03 9876 5432', '0398765432', '03 9876 5432'],
    'VIC number - hyphens' => ['03-9876-5432', '0398765432', '03 9876 5432'],
    'WA number' => ['0898765432', '0898765432', '08 9876 5432'],
    'WA Number - spaces' => ['08 9876 5432', '0898765432', '08 9876 5432'],
    'WA number - hyphens' => ['08-9876-5432', '0898765432', '08 9876 5432'],
    'QLD number' => ['0798765432', '0798765432', '07 9876 5432'],
    'QLD Number - spaces' => ['07 9876 5432', '0798765432', '07 9876 5432'],
    'QLD number - hyphens' => ['07-9876-5432', '0798765432', '07 9876 5432'],

    // Mobile numbers.
    'Mobile number' => ['0498765432', '0498765432', '0498 765 432'],
    'Mobile number - spaces' => ['0498 765 432', '0498765432', '0498 765 432'],
    'Mobile number - hyphens' => ['0498-765-432', '0498765432', '0498 765 432'],
    'Mobile number - country prefix' => ['61 498 765 432', '0498765432', '+61498 765 432'],
    'Mobile number - plus sign and zero' => ['+61 0498 765 432', '0498765432', '+61498 765 432'],
    'Mobile number - parenthesized country prefix' => ['(+61) 498 765 432', '0498765432', '+61498 765 432'],
    'Mobile number - country prefix with zero' => ['61 0498 765 432', '0498765432', '+61498 765 432'],

    // Landline numbers.
    'Landline without area code' => ['80111111', '80111111', '8011 1111'],
    'Landline with parenthesized area code' => ['(08) 8011 1111', '0880111111', '08 8011 1111'],
    'Landline without area code - spaces' => ['8011 1111', '80111111', '8011 1111'],
    'Landline without area code - hyphens' => ['8011-1111', '80111111', '8011 1111'],
    'Landline with international prefix' => ['+61398089131', '0398089131', '03 9808 9131'],

    // Business numbers.
    'Business number' => ['1300234567', '1300234567', '1300 234 567'],
    'Business number - spaces' => ['1300 234 567', '1300234567', '1300 234 567'],
    'Business number - hyphens' => ['1300-234-567', '1300234567', '1300 234 567'],
    'Business number - 1800 number' => ['1800234567', '1800234567', '1800 234 567'],

    // Marketing numbers.
    'Marketing number' => ['132244', '132244', '13 22 44'],
    'Marketing number - spaces' => ['13 22 44', '132244', '13 22 44'],
    'Marketing number - hyphens' => ['13-22-44', '132244', '13 22 44'],

    // Edge cases.
    'Broker uses this field for notes' => ['0400000000 (contact applicant during business hours)', '0400000000', '0400 000 000'],
    'Untrimmed' => ['    04000     00000    ', '0400000000', '0400 000 000'],
    'All zeroes' => ['0000000000', '0000000000', '0000000000'],
    'Marketing number with too many characters' => ['13-22-44-55', '132244', '13 22 44'],
]);
