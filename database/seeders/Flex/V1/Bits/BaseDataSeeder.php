<?php

namespace Database\Seeders\Flex\V1\Bits;

use Illuminate\Database\Seeder;

class BaseDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // IMPORTANT : DO NOT EVER TRUNCATE DATA OR DELETE RECORDS ON PRODUCTION - IDS MAY MISALIGN WITH REFERENCES. See Database\Seeds\Flex\V1\Bits\BaseData for details.

        $constants = BaseData::getConstants();

        foreach ($constants as $type => $data) {
            $modelClass = config("models.tenants.{$type}.class");
            $resource = $modelClass;

            foreach ($data as $record) {
                $resource::firstOrNew($record)->save();
            }
        }

        BaseData::setLayoutSpace();
    }
}
