<?php

namespace Database\Seeders\Tenant;

use App\Models\Application\Organisation;
use Illuminate\Database\Seeder;

abstract class OrganisationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate the themes table

        $data = $this->data();

        foreach ($data as $record) {
            Organisation::updateOrCreate(
                ['slug' => $record['slug']],
                $record
            );
        }
    }

    // Data that will feed THEME resource
    abstract protected function data(): array;
}
