<?php

namespace App\Quotes\Helpers;

class Common
{
    /**
     * Excel's PMT function
     */
    public static function pmt($rate, $nper, $pv, $fv = 0, $type = 0)
    {
        // don't allow divide by zero
        if ($nper == 0) {
            return 0;
        }

        $pv = -$pv;

        if ($rate > 0) {
            $rate = $rate / 100;
            $a = (pow(1 + $rate, $nper) - 1);

            if (! $a > 0) {
                return 0;
            }

            return (-$fv - $pv * pow(1 + $rate, $nper)) /
                (1 + ($rate * $type)) /
                ($a /
                $rate);
        } else {
            return (-$pv - $fv) / $nper; // return (-$pv - $fv) / $nper;
        }
    }

    /**
     * Excel's RATE Function
     */
    public static function rate($nper, $pmt, $pv, $fv = 0.0, $type = 0, $guess = 0.01)
    {
        $f = 0;
        $financial_max_iterations = 128;
        $financial_precision = 1.0e-08;

        $pv = -$pv;

        $rate = $guess;

        if (abs($rate) < $financial_precision) {
            $y = $pv * (1 + $nper * $rate) + $pmt * (1 + $rate * $type) * $nper + $fv;
        } else {
            $f = exp($nper * log(1 + $rate));
            $y = $pv * $f + $pmt * (1 / $rate + $type) * ($f - 1) + $fv;
        }
        $y0 = $pv + $pmt * $nper + $fv;
        $y1 = $pv * $f + $pmt * (1 / $rate + $type) * ($f - 1) + $fv;

        // find root by secant method
        $i = $x0 = 0.0;
        $x1 = $rate;

        while ((abs($y0 - $y1) > $financial_precision) && ($i < $financial_max_iterations)) {
            $rate = ($y1 * $x0 - $y0 * $x1) / ($y1 - $y0);
            $x0 = $x1;
            $x1 = $rate;

            if (abs($rate) < $financial_precision) {
                $y = $pv * (1 + $nper * $rate) + $pmt * (1 + $rate * $type) * $nper + $fv;
            } else {
                $f = exp($nper * log(1 + $rate));
                $y = $pv * $f + $pmt * (1 / $rate + $type) * ($f - 1) + $fv;
            }

            $y0 = $y1;
            $y1 = $y;
            $i++;
        }

        return $rate * 100;
    }

    public static function getPaymentTermsType($payment_terms)  // get payment terms type
    {
        if ($payment_terms == 'In Advance') {
            return 1;
        }

        return 0;
    }

    public static function pv($rate, $nper, $pmt, $fv, $type) // PV($R,$n,$pmt,$m=1)
    {
        if ($rate == 0) {
            return 0;
        }

        if ($rate) {
            $pv = (-$pmt * (1 + $rate * $type) * ((pow(1 + $rate, $nper) - 1) / $rate) - $fv) / pow(1 + $rate, $nper);
        } else {
            $pv = -$fv - $pmt * $nper;
        }

        return $pv;
    }

    public static function negativePMT($rate, $nper, $pv, $fv = 0, $type = 0)
    {
        if ($nper == 0) {
            return 0;
        }

        if ($rate > 0) {
            $pmt = (-$fv - $pv * pow(1 + $rate, $nper)) /
            (1 + $rate * $type) /
            ((pow(1 + $rate, $nper) - 1) / $rate);

            return $pmt;
        }

        return 0;
    }
}
