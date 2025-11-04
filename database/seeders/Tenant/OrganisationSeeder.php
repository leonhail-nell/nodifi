<?php

namespace Database\Seeders\Tenant;

use App\Models\Application\GroupOrganisation;
use Illuminate\Database\Seeder;

abstract class OrganisationSeeder extends Seeder
{
    // Data that will feed THEME resource
    abstract protected function data(): array;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // truncate the themes table

        $data = $this->data();

        foreach ($data as $record) {
            GroupOrganisation::updateOrCreate(
                ['slug' => $record['slug']],
                $record
            );
        }
    }
}
