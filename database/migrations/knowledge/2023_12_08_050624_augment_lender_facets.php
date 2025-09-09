<?php

declare(strict_types=1);

use App\Models\Knowledge\Lender;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            Schema::table('lender_facets', function (Blueprint $table) {
                $table->dropForeignIdFor(Lender::class);
            });

            Schema::table('lender_facets', function (Blueprint $table) {
                $table->after('loan_type', function (Blueprint $table) {
                    $table->string('classification')->nullable()->default(null);
                    $table->string('industry')->nullable()->default(null);
                });

                $table->dropUnique('lender_facets_lender_id_applicant_type_loan_type_type_unique');
            });

            Schema::table('lender_facets', function (Blueprint $table) {
                $table->foreign('lender_id')->references('id')->on('lenders')->cascadeOnDelete()->cascadeOnUpdate();
            });
        });
    }
};
