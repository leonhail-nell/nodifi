<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('privacy_disclosures', function (Blueprint $table) {
            $table->after('person_id', function (Blueprint $table) {
                $table->string('document_id')->default(null)->nullable();
                $table->string('first_name');
                $table->string('last_name');
                $table->string('phone');
                $table->string('email');
            });

            $table->datetime('expired_at')->nullable()->default(null)->after('signed_at');
        });
    }
};
