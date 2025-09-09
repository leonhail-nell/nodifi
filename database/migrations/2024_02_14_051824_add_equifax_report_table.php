<?php

declare(strict_types=1);

use App\Equifax\Enums\Status;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('equifax_reports', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('group_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate();
            $table->foreign('group_id')->references('id')->on('groups')->cascadeOnUpdate();

            $table->string('equifax_id')->nullable();
            $table->string('report_type');
            $table->text('description');
            $table->string('status')->default(Status::Pending->name);
            $table->text('request')->nullable();
            $table->text('response')->nullable();
            $table->timestamps();
        });
    }
};
