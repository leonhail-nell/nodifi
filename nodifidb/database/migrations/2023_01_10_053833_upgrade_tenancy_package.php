<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpgradeTenancyPackage extends Migration
{
    public function up()
    {
        Schema::table('domains', function (Blueprint $table) {
            $table->id()->first();
            $table->timestamps();
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->json('data')->nullable()->change();
            $table->timestamps();
        });

        DB::table('domains')->update([
            'created_at' => Date::now(),
            'updated_at' => Date::now(),
        ]);
    }
}
