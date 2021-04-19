<?php

namespace Database\Seeds\Flex\V1\Bits;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use Database\Seeds\Flex\V1\Bits\BaseData;

class BaseDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	// IMPORTANT : DO NOT EVER TRUNCATE DATA OR DELETE RECORDS ON PRODUCTION - IDS MAY MISALIGN WITH REFERENCES. See Database\Seeds\Flex\V1\Bits\BaseData for details.

        $constants = BaseData::getConstants();

        foreach($constants as $type => $data)
        {
            $resource = Resources::getClass($type);

            foreach($data as $record)
            {
                $resource::firstOrNew($record)->save();
            }
        }

        BaseData::setLayoutSpace();
    }
}