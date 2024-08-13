<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('lenders', function (Blueprint $table) {
            $table->after('centrelink_only', function (Blueprint $table) {
                $table->boolean('show_in_knowledge')->default(false);
                $table->boolean('show_in_lender_hub')->default(false);
            });
        });
    }
};
