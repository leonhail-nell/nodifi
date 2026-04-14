<?php

declare(strict_types=1);

use App\DataImport\Concerns\ExtractsRowValues;
use Carbon\Carbon;

$helper = new class()
{
    use ExtractsRowValues;

    public static function testString(array $row, string $key): ?string
    {
        return self::string($row, $key);
    }

    public static function testFloat(array $row, string $key): ?float
    {
        return self::float($row, $key);
    }

    public static function testInt(array $row, string $key): ?int
    {
        return self::int($row, $key);
    }

    public static function testDate(array $row, string $key): ?Carbon
    {
        return self::date($row, $key);
    }

    public static function testBoolean(array $row, string $key): bool
    {
        return self::boolean($row, $key);
    }
};

describe('ExtractsRowValues', function () use ($helper) {
    it('extracts trimmed strings', function () use ($helper) {
        expect($helper::testString(['name' => '  Sam  '], 'name'))->toBe('Sam');
        expect($helper::testString(['name' => ''], 'name'))->toBeNull();
        expect($helper::testString(['name' => null], 'name'))->toBeNull();
        expect($helper::testString([], 'name'))->toBeNull();
    });

    it('extracts floats', function () use ($helper) {
        expect($helper::testFloat(['amount' => '123.45'], 'amount'))->toBe(123.45);
        expect($helper::testFloat(['amount' => '0'], 'amount'))->toBe(0.0);
        expect($helper::testFloat(['amount' => ''], 'amount'))->toBeNull();
        expect($helper::testFloat([], 'amount'))->toBeNull();
    });

    it('extracts integers', function () use ($helper) {
        expect($helper::testInt(['term' => '60'], 'term'))->toBe(60);
        expect($helper::testInt(['term' => ''], 'term'))->toBeNull();
        expect($helper::testInt([], 'term'))->toBeNull();
    });

    it('extracts dates', function () use ($helper) {
        expect($helper::testDate(['dob' => '2000-01-15'], 'dob')->format('Y-m-d'))->toBe('2000-01-15');
        expect($helper::testDate(['dob' => ''], 'dob'))->toBeNull();
        expect($helper::testDate([], 'dob'))->toBeNull();
    });

    it('extracts booleans', function () use ($helper) {
        expect($helper::testBoolean(['flag' => 'yes'], 'flag'))->toBeTrue();
        expect($helper::testBoolean(['flag' => 'Yes'], 'flag'))->toBeTrue();
        expect($helper::testBoolean(['flag' => 'true'], 'flag'))->toBeTrue();
        expect($helper::testBoolean(['flag' => '1'], 'flag'))->toBeTrue();
        expect($helper::testBoolean(['flag' => true], 'flag'))->toBeTrue();
        expect($helper::testBoolean(['flag' => 'no'], 'flag'))->toBeFalse();
        expect($helper::testBoolean(['flag' => ''], 'flag'))->toBeFalse();
        expect($helper::testBoolean([], 'flag'))->toBeFalse();
    });
});
