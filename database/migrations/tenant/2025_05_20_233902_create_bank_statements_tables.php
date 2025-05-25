<?php

declare(strict_types=1);

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('bank_statement_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('application_id');
            $table->unsignedBigInteger('recipient_id');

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

            $table->boolean('is_revoked')->default(false);
            $table->timestampTz('expires_at');
            $table->integer('statement_period')->default(StatementPeriod::NinetyDays->value);
            $table->string('request_type')->default(RequestType::Individual->value);
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('bank_statement_request_individual_subjects', function (Blueprint $table) {
            $table->unsignedBigInteger('bank_statement_request_id');
            $table->unsignedBigInteger('person_id');

            $table
                ->foreign('bank_statement_request_id', 'bank_statement_individual_subject_foreign_key_to_request')
                ->references('id')
                ->on('bank_statement_requests')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('person_id', 'bank_statement_individual_subject_foreign_key_to_people')
                ->references('id')
                ->on('people')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('bank_statement_request_business_subjects', function (Blueprint $table) {
            $table->unsignedBigInteger('bank_statement_request_id');
            $table->unsignedBigInteger('business_id');

            $table
                ->foreign('bank_statement_request_id', 'bank_statement_business_subject_foreign_key_to_request')
                ->references('id')
                ->on('bank_statement_requests')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('business_id', 'bank_statement_business_subject_foreign_key_to_business')
                ->references('id')
                ->on('businesses')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
