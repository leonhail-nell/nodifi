<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('document_collection_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('application_id');
            $table->unsignedBigInteger('recipient_id')->nullable();
            $table->string('recipient_email')->nullable();
            $table->string('recipient_phone')->nullable();
            $table->boolean('via_phone')->nullable();
            $table->timestampTz('revoked_at')->nullable()->default(null);
            $table->timestampTz('expires_at');
            $table->timestampsTz();
            $table->softDeletesTz();

            $table
                ->foreign('application_id')
                ->references('id')
                ->on('applications')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('recipient_id')
                ->references('id')
                ->on('people')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('document_collection_subjects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('document_collection_request_id');
            $table->unsignedBigInteger('person_id')->nullable();
            $table->unsignedBigInteger('business_id')->nullable();
            $table->timestampsTz();

            $table
                ->foreign('document_collection_request_id', 'document_collection_subject_to_document_collection_requests')
                ->references('id')
                ->on('document_collection_requests')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('person_id', 'document_collection_subject_to_people')
                ->references('id')
                ->on('people')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('business_id', 'document_collection_subject_to_businesses')
                ->references('id')
                ->on('businesses')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('document_collection_documents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('document_collection_subject_id');
            $table->string('type');
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->timestampsTz();

            $table
                ->foreign('document_collection_subject_id', 'document_collection_document_to_document_collection_subjects')
                ->references('id')
                ->on('document_collection_subjects')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
