<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('document_collection_files', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('document_collection_request_id');
            $table->unsignedBigInteger('person_id')->nullable();
            $table->unsignedBigInteger('business_id')->nullable();
            $table->string('type');
            $table->string('custom_name')->default('');
            $table->string('box_id')->nullable();
            $table->timestamps();

            $table
                ->foreign('document_collection_request_id', 'document_collection_file_to_document_collection_requests')
                ->references('id')
                ->on('document_collection_requests')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('person_id', 'document_collection_file_to_people')
                ->references('id')
                ->on('people')
                ->nullOnDelete()
                ->nullOnUpdate();

            $table
                ->foreign('business_id', 'document_collection_file_to_businesses')
                ->references('id')
                ->on('businesses')
                ->nullOnDelete()
                ->nullOnUpdate();
        });
    }
};
