<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('hem_family_situations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedTinyInteger('dependants');
            $table->string('relationship_status');
            $table->timestamps();

            $table->unique(['relationship_status', 'dependants']);
        });
    }
};
