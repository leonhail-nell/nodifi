<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\Lender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class HemsLendersSeeder extends Seeder
{
    public function run(): void
    {
        Lender::insertOrIgnore([
            ['id' => 4, 'name' => 'Pepper', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 5, 'name' => 'Plenti', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 6, 'name' => 'WISR', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 7, 'name' => 'Macquarie', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 15, 'name' => 'Latitude', 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
