<?php

namespace App\Jobs\Tenancy;

use Stancl\Tenancy\Jobs\MigrateDatabase as BaseMigrateDatabase;

class MigrateDatabase extends BaseMigrateDatabase
{
    public function handle(): void
    {
        if ($this->tenant->getInternal('should_migrate') === false) {
            return;
        }

        parent::handle();
    }
}
