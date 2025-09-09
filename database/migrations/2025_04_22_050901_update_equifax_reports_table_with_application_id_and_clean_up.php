<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('equifax_reports', function (Blueprint $table) {
            $table->string('name')
                ->after('price')
                ->nullable()
                ->default(null);

            $table->foreignIdFor(Application::class)
                ->after('id')
                ->nullable()
                ->default(null)
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
                ->constrained('applications');

            $table->dropColumn([
                'first_name',
                'last_name',
                'current_address',
                'score_seeker_report_type',
                'account_type',
                'enquiry_amount',
                'file_number',
                'permission_type',
            ]);
        });
    }
};
