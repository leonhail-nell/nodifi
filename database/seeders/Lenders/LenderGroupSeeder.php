<?php

namespace Database\Seeders\Lenders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LenderGroupSeeder extends Seeder
{
    public function run(): void
    {
        DB::raw(<<<'EOF'
                INSERT IGNORE INTO
                group_lender (lender_id, group_id, show_on_privacy, created_at, updated_at)
            SELECT
                lenders.id AS lender_id,
                groups.id AS group_id,
                TRUE AS show_on_privacy,
                NOW() AS created_at,
                NOW() AS updated_at
            FROM
                lenders
                CROSS JOIN `groups`
            WHERE
                lenders.on_panel = TRUE;
        EOF);
    }
}
