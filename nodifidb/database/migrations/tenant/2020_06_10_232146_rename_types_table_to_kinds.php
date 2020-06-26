<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameTypesTableToKinds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('types', 'kinds');

        Schema::table('kinds', function (Blueprint $table) {
            $table->renameColumn('parent_type_id', 'parent_kind_id');
        });

        $this->renameReferenceColumns();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::rename('kinds', 'types');

        Schema::table('types', function (Blueprint $table) {
            $table->renameColumn('parent_kind_id', 'parent_type_id');
        });

        $this->renameReferenceColumns(true);
    }

    private function renameReferenceColumns($rollback = false) {
        $tables = [
            'liabilities', 'loans', 'people', 'businesses', 
            'references', 'purchases', 'incomes', 'expenses', 'assets'
        ];

        list($from, $to) = $rollback ? ['kind_id', 'type_id'] : ['type_id', 'kind_id'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $tbl) use ($from, $to) {
                $tbl->renameColumn($from, $to);
            });
        }
    }
}
