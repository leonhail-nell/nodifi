<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('splits', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->unique();
            $table->string('kind_id');
            $table->unsignedBigInteger('group_id');
            $table->integer('split_percentage');
            $table->timestamps();

            $table->unique(['kind_id', 'group_id']);
            $table->foreign('kind_id')->references('id')->on('kinds');
            $table->foreign('group_id')->references('id')->on('groups');
        });
    }
};
