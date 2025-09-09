<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('broker_acknowledgements', function (Blueprint $table) {
            $table->after('person_id', function (Blueprint $table) {
                $table->string('lender')->nullable();
                $table->string('business_name')->nullable();
            });
        });
    }
};
