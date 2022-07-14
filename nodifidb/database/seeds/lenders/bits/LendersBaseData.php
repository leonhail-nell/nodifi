<?php

/*
 *
 * BaseData (for use in LenderSeeder)
 *
 * IMPORTANT!
 *
 * DO NOT change 'slug' once records are seeded on production
 * - Changing 'slug' value WILL BREAK references in the seeding and in API client consumption).
 *
 *
 */

namespace Database\Seeds\Lenders\Bits;

class LendersBaseData
{
    const LENDERS = [
        [
            'name' => 'Other',
            'slug' => 'other',
        ],
        [
            'name' => 'Angle',
            'slug' => 'angle',
        ],
        [
            'name' => 'ANZ',
            'slug' => 'anz',
        ],
        [
            'name' => 'Macquarie',
            'slug' => 'macquarie',
        ],
        [
            'name' => 'Pepper',
            'slug' => 'pepper',
        ],
        [
            'name' => 'Metro',
            'slug' => 'metro',
        ],
        [
            'name' => 'Capital',
            'slug' => 'capital',
        ],
        [
            'name' => 'First Mac',
            'slug' => 'first-mac',
        ],
        [
            'name' => 'NAB',
            'slug' => 'nab',
        ],
        [
            'name' => 'Westpac',
            'slug' => 'westpac',
        ],
        [
            'name' => 'Plenti',
            'slug' => 'plenti',
        ],
        [
            'name' => 'Liberty',
            'slug' => 'liberty',
        ],
        [
            'name' => 'AMMF',
            'slug' => 'ammf',
        ],
        [
            'name' => 'AFS',
            'slug' => 'afs',
        ],
        [
            'name' => 'Latitude',
            'slug' => 'latitude',
        ],
        [
            'name' => 'Wisr',
            'slug' => 'wisr',
        ],
        [
            'name' => 'Resimac',
            'slug' => 'resimac',
        ],
        [
            'name' => 'Morris',
            'slug' => 'morris',
        ],
        [
            'name' => 'Society One',
            'slug' => 'society-one',
        ],
        [
            'name' => 'Now Finance',
            'slug' => 'now-finance',
        ]
    ];

    public static function lenders()
    {
        return self::LENDERS;
    }
}
