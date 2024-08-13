<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('lenders', function (Blueprint $table) {
            $table->string('business_name')->default('')->after('logo');
            $table->unsignedInteger('address_id')->nullable()->after('id');

            $table->foreign('address_id')->references('id')->on('addresses')->nullOnDelete();
        });
    }
};
