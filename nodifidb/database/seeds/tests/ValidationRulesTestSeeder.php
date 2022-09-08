<?php

use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ValidationRulesTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('validation_rules')->insert([
            [
                'id'        => 'test-19',
                'active'    => 1,
                'field_id'  => '10-1',
                'resource'  => 'assets',
                'strict'    => 1,
                'level'     => 'field',
                'name'      => 'asset_description_required',
                'value'     => 'validator',
                'validator' => 'Laravel',
                'data'      => json_encode([
                    'rule' => 'required',
                ]),
            ],
            [
                'id'        => 'test-20',
                'active'    => 1,
                'field_id'  => '10-3',
                'resource'  => 'assets',
                'strict'    => 1,
                'level'     => 'field',
                'name'      => 'bank_account_name_in',
                'value'     => 'validator',
                'validator' => 'Laravel',
                'data'      => json_encode([
                    'rule' => 'in:Banco De Oro,Security Bank',
                ]),
            ],
            [
                'id'        => 'test-21',
                'active'    => 1,
                'field_id'  => null,
                'resource'  => 'applications',
                'strict'    => '0',
                'level'     => 'record',
                'name'      => null,
                'value'     => null,
                'validator' => 'RelatedRequired',
                'data'      => json_encode([
                    'related' => [
                        'relationship' => 'loan',
                        'min' => 1,
                        'max' => 1,
                    ],
                ]),
            ],
            [
                'id'        => 'test-22',
                'active'    => 1,
                'field_id'  => '1-1',
                'resource'  => 'applications',
                'strict'    => 1,
                'level'     => 'field',
                'name'      => 'status_in',
                'value'     => 'validator',
                'validator' => 'Laravel',
                'data'      => json_encode([
                    'rule' => 'in:'.implode(',', ApplicationStatus::toValues()),
                ]),
            ],
            [
                'id'        => 'test-23',
                'active'    => 1,
                'field_id'  => '57-3',
                'resource'  => 'assister-submissions',
                'strict'    => 1,
                'level'     => 'field',
                'name'      => 'external_data',
                'value'     => 'validator',
                'validator' => 'Laravel',
                'data'      => json_encode([
                    'rule' => 'array',
                ]),
            ],
            [
                'id'        => 'test-24',
                'active'    => 1,
                'field_id'  => '1-2',
                'resource'  => 'applications',
                'strict'    => 1,
                'level'     => 'field',
                'name'      => 'stage_in',
                'value'     => 'validator',
                'validator' => 'Laravel',
                'data'      => json_encode([
                    'rule' => 'in:'.implode(',', ApplicationStage::toValues()),
                ]),
            ],
            [
                'id'        => 'test-25',
                'active'    => 1,
                'field_id'  => '1-3',
                'resource'  => 'applications',
                'strict'    => 1,
                'level'     => 'field',
                'name'      => 'target_in',
                'value'     => 'validator',
                'validator' => 'Laravel',
                'data'      => json_encode([
                    'rule' => 'in:'.implode(',', ApplicationTarget::toValues()),
                ]),
            ],
            [
                'id'        => 'test-26',
                'active'    => 1,
                'field_id'  => '60-4',
                'resource'  => 'lender-submissions',
                'strict'    => 1,
                'level'     => 'field',
                'name'      => 'external_data',
                'value'     => 'validator',
                'validator' => 'Laravel',
                'data'      => json_encode([
                    'rule' => 'array',
                ]),
            ],
        ]);
    }
}
