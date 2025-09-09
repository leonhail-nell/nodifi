<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('connectors', function (Blueprint $table) {
            $table->timestamp('deleted_at')->after('updated_at')->nullable()->default(null)->index();
        });

        DB::table('connectors')->where('active', false)->update(['deleted_at' => Date::now()]);

        Schema::table('connectors', function (Blueprint $table) {
            $table->dropColumn('active');
        });
    }
};
