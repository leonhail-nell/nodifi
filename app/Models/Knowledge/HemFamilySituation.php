<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class HemFamilySituation extends Model
{
    use HasFactory;

    public const SINGLE_0_DEPENDANTS = 1;

    public const SINGLE_1_DEPENDANT = 2;

    public const SINGLE_2_DEPENDANTS = 3;

    public const SINGLE_3_DEPENDANTS = 4;

    public const SINGLE_4_DEPENDANTS = 5;

    public const SINGLE_5_DEPENDANTS = 6;

    public const SINGLE_6_DEPENDANTS = 7;

    public const SINGLE_7_DEPENDANTS = 8;

    public const SINGLE_8_DEPENDANTS = 9;

    public const PARTNERED_0_DEPENDANTS = 10;

    public const PARTNERED_1_DEPENDANT = 11;

    public const PARTNERED_2_DEPENDANTS = 12;

    public const PARTNERED_3_DEPENDANTS = 13;

    public const PARTNERED_4_DEPENDANTS = 14;

    public const PARTNERED_5_DEPENDANTS = 15;

    public const PARTNERED_6_DEPENDANTS = 16;

    public const PARTNERED_7_DEPENDANTS = 17;

    public const PARTNERED_8_DEPENDANTS = 18;

    protected function casts(): array
    {
        return [
            'dependants' => 'integer',
        ];
    }
}
