<?php

namespace Database\Seeders\Tenant\App;

use Database\Seeders\Tenant\ThemeSeeder;

class ThemesTableSeeder extends ThemeSeeder
{
    protected function data(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'LMG',
                'slug' => 'lmg',
            ],
        ];
    }
}
