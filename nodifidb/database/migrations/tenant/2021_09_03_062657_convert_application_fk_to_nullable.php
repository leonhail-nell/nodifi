<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConvertApplicationFkToNullable extends Migration
{
    const FAM_TABLES = [
        'loans', 'boxes', 'purchases', 'addresses', 'occupancies',
        'people', 'businesses', 'references', 'assets',
        'liabilities', 'incomes', 'expenses', 'validations',
        'flx1_flow_statuses', 'parts', 'subs', 'bids', 'leads',
        'calculations', 'mapping_results', 'file_notes',
    ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach (self::FAM_TABLES as $table) {
            $this->changeToNullable($table);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach (self::FAM_TABLES as $table) {
            $this->changeToNullable($table, false);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    private function changeToNullable($tableName, $isNullable = true)
    {
        Schema::table($tableName, function (Blueprint $table) use ($isNullable) {
            $table->unsignedInteger('application_id')->nullable($isNullable)->change();
        });
    }
}
