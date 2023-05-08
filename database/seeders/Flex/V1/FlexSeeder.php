<?php

namespace Database\Seeders\Flex\V1;

use App\Models\Flex\Component;
use App\Models\Flex\Layout;
use App\Models\Flex\MethodType;
use App\Models\Flex\Space;
use App\Models\Flex\StateType;
use App\Models\Flex\Subscription;
use Database\Seeders\Flex\V1\Bits\BaseDataSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlexSeeder extends Seeder
{
    public function run(): void
    {
        // IMPORTANT
        // truncate all tables before seeding to avoid possiblity of duplicates and id shifts.
        // As long as they're truncated (auto increment reset to 0), the auto increment will ensure the re-seeded records match the existing records as long as
        // any newly added records are ADDED TO THE END of their seeding arrays in the BaseData. NEVER INSERT INBETWEEN OR BEFORE existing records. NEVER REMOVE records.
        // Read more in Database\Seeds\Flex\V1\Bits\BaseData

        // The Flex tables will only be truncated when configured to do so. Truncating the tables
        // always leads to issues with transaction rollback that is used when running tests.
        if (config('testing.should_truncate_flex')) {
            $this->truncateFlexTables();
        }

        // seed

        $this->call(BaseDataSeeder::class);
    }

    protected function truncateFlexTables()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Component::query()->truncate();
        Layout::query()->truncate();
        Space::query()->truncate();
        Subscription::query()->truncate();
        DB::table('flx1_layout_space')->truncate();
        StateType::query()->truncate();
        MethodType::query()->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
