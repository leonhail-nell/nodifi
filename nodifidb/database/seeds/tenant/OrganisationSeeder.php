<?php

namespace Database\Seeds\Tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Organisation;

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
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('organisations'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $data = $this->data();

        foreach ($data as $record) {
            Organisation::create($record);
        }
    }

    // Data that will feed THEME resource
    abstract protected function data(): Array;
}
