<?php

declare(strict_types=1);

namespace App\Lenders\Actions;

use Illuminate\Support\Facades\DB;

class CreateOnPanelLendersForGroup
{
    public function __invoke(string $groupId): void
    {
        DB::insert(' INSERT IGNORE INTO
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
                lenders.on_panel = TRUE AND groups.id = (?)', [$groupId]);
    }
}
