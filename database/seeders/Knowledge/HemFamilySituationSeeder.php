<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\HemFamilySituation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class HemFamilySituationSeeder extends Seeder
{
    public function run(): void
    {
        HemFamilySituation::insert([
            // Single
            ['id' => 1, 'dependants' => 0, 'relationship_status' => 'Single', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 2, 'dependants' => 1, 'relationship_status' => 'Single', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 3, 'dependants' => 2, 'relationship_status' => 'Single', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 4, 'dependants' => 3, 'relationship_status' => 'Single', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 5, 'dependants' => 4, 'relationship_status' => 'Single', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 6, 'dependants' => 5, 'relationship_status' => 'Single', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 7, 'dependants' => 6, 'relationship_status' => 'Single', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 8, 'dependants' => 7, 'relationship_status' => 'Single', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 9, 'dependants' => 8, 'relationship_status' => 'Single', 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // Partnered
            ['id' => 10, 'dependants' => 0, 'relationship_status' => 'Partnered', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 11, 'dependants' => 1, 'relationship_status' => 'Partnered', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 12, 'dependants' => 2, 'relationship_status' => 'Partnered', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 13, 'dependants' => 3, 'relationship_status' => 'Partnered', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 14, 'dependants' => 4, 'relationship_status' => 'Partnered', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 15, 'dependants' => 5, 'relationship_status' => 'Partnered', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 16, 'dependants' => 6, 'relationship_status' => 'Partnered', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 17, 'dependants' => 7, 'relationship_status' => 'Partnered', 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 18, 'dependants' => 8, 'relationship_status' => 'Partnered', 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
