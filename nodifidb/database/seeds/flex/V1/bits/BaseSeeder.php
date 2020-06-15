<?php

namespace Database\Seeds\Flex\V1\Bits;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class BaseSeeder extends Seeder
{
    const PREFIX = 'flx1_';

    protected $layouts;
    protected $spaces;
    protected $components;
    protected $flows;
    protected $steps;
    protected $blocks;
    protected $settings;

    public function __construct() {
        $this->populate();
    }

    protected function get($table, $where) {
        return DB::table($this->getPrefixedTable($table))->where($where)->first();
    }

    protected function insert($table, $data, $config=[]) {
        $table = $this->getPrefixedTable($table);

        foreach ($data as $key => $row) {
            if (DB::table($table)->where($row)->doesntexist()) {
                $row = array_merge($row, $this->getTimestamps($table));

                DB::table($table)->insert($row);
            }
        }
    }

    private function getTimestamps($table) {
        $table = $this->getPrefixedTable($table);

        $hasTimestamps = Schema::hasColumn($table, 'created_at') &&
                        Schema::hasColumn($table, 'updated_at');

        return $hasTimestamps ? [
            "created_at" =>  Carbon::now(),
            "updated_at" => Carbon::now(),
        ] : [];
    }

    private function getPrefixedTable($table) {
        return self::PREFIX . $table;
    }

    private function populate() {
        $this->flows = [
            1 => [
                'slug'        => 'flex-1-test-1',
                'description' => 'Tests',
                'controller'  => 'Flex1Test1FlowController',
            ],
            2 => [
                'slug'        => 'flex-1-flow-1',
                'description' => 'Tests',
                'controller'  => 'Flex1Flow1FlowController',
            ],
            3 => [
                'slug'        => 'flex-1-flow-2',
                'description' => 'Tests',
                'controller'  => 'Flex1Flow2FlowController',
            ],
            4 => [
                'slug'        => 'flex-2-flow-1',
                'description' => 'Tests',
                'controller'  => 'Flex2Flow1FlowController',
            ],
            5  => [
                'slug'        => 'flex-2-flow-2',
                'description' => 'Tests',
                'controller'  => 'Flex2Flow2FlowController',
            ],
        ];

        $this->steps = [
            1 => ['name' => 'Test Step A'],
            2 => ['name' => 'Test Step B'],
            3 => ['name' => 'Purchase Details'],
            4 => ['name' => 'Credit History Details']
        ];

        $this->layouts = [
            1 => ['name' => 'FullWidth1'],
            2 => ['name' => 'LeftSideBar1'],
            3 => ['name' => 'RightSideBar1'],
            4 => ['name' => 'DualSideBar1'],
        ];

        $this->spaces = [
            1 => ['name' => 'Header'],
            2 => ['name' => 'Footer'],
            3 => ['name' => 'Page'],
            4 => ['name' => 'LeftSideBar'],
            5 => ['name' => 'RightSideBar'],
        ];

        $this->components = [
            1 => ['name' => 'HelloWorld1'],
            2 => ['name' => 'HelloWorld2'],
            3 => ['name' => 'HelloWorld3'],
            4 => ['name' => 'StepIncrementer1'],
            5 => ['name' => 'StepSelector1'],
            6 => ['name' => 'TestEditor1'],
            7 => ['name' => 'PurchaseEditor1'],
            8 => ['name' => 'CreditHistoryEditor1'],
            9 => ['name' => 'Header1'],
            10 => ['name' => 'Footer1'],
        ];

        $this->subscriptions = [
            1 => ['name' => 'Stepable'],
            2 => ['name' => 'Navable'],
        ];

        $this->blocks = [
            1 => ['component' => $this->components[9], 'space'  => $this->spaces[1], 'order' => 1, 'step' => $this->steps[1]],
            2 => ['component' => $this->components[6], 'space'  => $this->spaces[3], 'order' => 1, 'step' => $this->steps[1]],
            3 => ['component' => $this->components[4], 'space'  => $this->spaces[3], 'order' => 2, 'step' => $this->steps[1]],
            4 => ['component' => $this->components[1], 'space'  => $this->spaces[4], 'order' => 1, 'step' => $this->steps[1]],
            5 => ['component' => $this->components[5], 'space'  => $this->spaces[4], 'order' => 2, 'step' => $this->steps[1]],
            6 => ['component' => $this->components[2], 'space'  => $this->spaces[5], 'order' => 1, 'step' => $this->steps[1]],
            7 => ['component' => $this->components[3], 'space'  => $this->spaces[5], 'order' => 2, 'step' => $this->steps[1]],
            8 => ['component' => $this->components[10], 'space' => $this->spaces[2], 'order' => 1, 'step' => $this->steps[1]],
        ];


        $this->settings = [
            1 => ['name' => 'showLeftSideBarToggleButton', 'value' => 1, 'context' => 'component'],
            2 => ['name' => 'showLeftSideBarMinimiseButton', 'value' => 1, 'context' => 'component']
        ];
    }
}
