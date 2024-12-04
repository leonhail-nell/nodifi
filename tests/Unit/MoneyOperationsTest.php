<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Nodifi\Money\Money;
use Brick\Math\RoundingMode;
use InvalidArgumentException;
use Tests\TestCase;

uses(TestCase::class);

describe('Money Operations', function () {
    it('can add numbers', function () {
        $result = Money::make(3.33)
            ->plus(3.33)
            ->plus(3.33)
            ->add(Money::make(3.33), Money::make(3.33))
            ->plus(3.33);

        expect($result->toDecimal())->toBe('19.98');
    });

    it('can subtract numbers', function () {
        $result = Money::make(10)
            ->minus(3.33)
            ->minus(3.33)
            ->minus(3.33);

        expect($result->toDecimal())->toBe('0.01');
    });

    it('can divide numbers', function () {
        $result = Money::make(100)
            ->dividedBy(3)
            ->dividedBy(2);

        expect($result->toDecimal())->toBe('16.66');
    });

    it('can multiply numbers', function () {
        $result = Money::make(10)
            ->multipliedBy(3.33)
            ->multipliedBy(0.5);

        expect($result->toDecimal())->toBe('16.65');
    });

    it('can add numbers rationally', function () {
        $result = Money::make(3.33)
            ->toRational()
            ->plus(3.33333333)
            ->plus(3.33333333)
            ->plus(3.33333333)
            ->plus(3.33333333)
            ->plus(3.33333333)
            ->toMoney();

        expect($result->toDecimal())->toBe('20.00');
    });

    it('can subtract numbers rationally', function () {
        $result = Money::make(10)
            ->toRational()
            ->minus(3.33333333333)
            ->minus(3.33333333333)
            ->minus(3.33333333333)
            ->toMoney();

        expect($result->toDecimal())->toBe('0.00');
    });

    it('can divide numbers rationally', function () {
        $result = Money::make(100)
            ->toRational()
            ->dividedBy(3)
            ->dividedBy(2)
            ->toMoney();

        expect($result->toDecimal())->toBe('16.67');
    });

    it('can multiply numbers rationally', function () {
        $result = Money::make(10)
            ->toRational()
            ->multipliedBy(3.333333333333)
            ->multipliedBy(0.5)
            ->toMoney();

        expect($result->toDecimal())->toBe('16.67');
    });

    it('can chain many operations', function () {
        $result = Money::make(0)
            ->plus(10.33)
            ->dividedBy(3)
            ->multipliedBy(100)
            ->minus(0.66);

        expect($result->toDecimal())->toBe('343.34');
    });

    it('can chain many operations rationally', function () {
        $result = Money::make(0)
            ->toRational()
            ->plus(10.333333333)
            ->dividedBy(3)
            ->multipliedBy(100)
            ->minus(0.666666666)
            ->toMoney();

        expect($result->toDecimal())->toBe('343.78');
    });

    it('does not lose floating point precision when performing operations', function () {
        $result = Money::make(10)
            ->dividedBy(3)
            ->multipliedBy(2);

        $betterResult = Money::make(10)
            ->toRational()
            ->dividedBy(3)
            ->multipliedBy(2)
            ->toMoney();

        expect($result->toDecimal())->toBe('6.66');
        expect($betterResult->toDecimal())->toBe('6.67');
    });

    it('allows the use of different rounding modes', function () {
        $down = Money::make(10.255, RoundingMode::DOWN);
        $up = Money::make(10.255, RoundingMode::UP);
        $halfEvenDown = Money::make(10.255);
        $halfEvenUp = Money::make(10.265);

        $roundDownFromRational = Money::make(10)
            ->toRational()
            ->dividedBy(3)
            ->multipliedBy(2)
            ->toMoney(RoundingMode::DOWN);

        $roundUpFromRational = Money::make(10)
            ->toRational()
            ->dividedBy(3)
            ->multipliedBy(2)
            ->toMoney(RoundingMode::UP);

        expect($down->toDecimal())->toBe('10.25');
        expect($up->toDecimal())->toBe('10.26');
        expect($halfEvenDown->toDecimal())->toBe('10.26');
        expect($halfEvenUp->toDecimal())->toBe('10.26');
        expect($roundDownFromRational->toDecimal())->toBe('6.66');
        expect($roundUpFromRational->toDecimal())->toBe('6.67');
    });

    it('can accurately calculate a gst of 10% for a value including gst', function () {
        $withoutGst = Money::make(100)
            ->toRational()
            ->dividedBy(11)
            ->multipliedBy(10)
            ->toMoney();

        $gst = Money::make(100)
            ->dividedBy(11);

        $total = $gst->plus($withoutGst);

        expect($total->toDecimal())->toBe('100.00');
    });

    it('can accurately calculate the gst of 10% for a value excluding gst', function () {
        $withGst = Money::make(9090.44)
            ->toRational()
            ->dividedBy(10)
            ->multipliedBy(11)
            ->toMoney();

        $gst = Money::make(9090.44)
            ->dividedBy(10);

        $withoutGst = $withGst->minus($gst);

        expect($withoutGst->toDecimal())->toBe('9090.44');
    });

    describe('percentageOf utility function', function () {
        it('can calculate a percentage between two values', function () {
            $result = Money::make(10)
                ->percentageOf(Money::make(30));

            expect($result->toFloat())
                ->toBe(33.33);
        });

        it('can calculate a percentage between two values of set scale', function () {
            $result = Money::make(10)
                ->percentageOf(Money::make(30), scale: 5);

            expect($result->toFloat())
                ->toBe(33.33333);
        });

        it('allows the use of different rounding modes', function () {
            $down = Money::make(10)->percentageOf(Money::make(30), roundingMode: RoundingMode::DOWN);
            $up = Money::make(10)->percentageOf(Money::make(30), roundingMode: RoundingMode::UP);
            $halfDown = Money::make(10)->percentageOf(Money::make(30));
            $halfUp = Money::make(20)->percentageOf(Money::make(30));

            expect($down->toFloat())->toBe(33.33);
            expect($up->toFloat())->toBe(33.34);
            expect($halfDown->toFloat())->toBe(33.33);
            expect($halfUp->toFloat())->toBe(66.67);
        });

        it('throws an error if flag provided and divisor is zero', function () {
            Money::make(10)
                ->percentageOf(Money::make(0), throwZeroException: true);
        })->throws(InvalidArgumentException::class);

        it('should return zero if flag not provided and divisor is zero', function () {
            $result = Money::make(10)
                ->percentageOf(Money::make(0));

            expect($result->toFloat())
                ->toBe(0.0);
        });
    });

    it('can add and remove GST to a value', function () {
        $value = Money::make(100);

        expect($value->addGst()->toFloat())->toBe(110.0);
        expect($value->removeGst()->toFloat())->toBe(90.91);
    });

    it('can add and remove GST from zero.', function () {
        $zero = Money::make(0);

        expect($zero->addGst()->toFloat())->toBe(0.0);
        expect($zero->removeGst()->toFloat())->toBe(0.0);
    });
});
