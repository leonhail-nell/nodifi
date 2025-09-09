<?php

declare(strict_types=1);

use App\Models\Application\EquifaxReport;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('equifax_reports', function (Blueprint $table) {
            $table->text('current_address')->nullable()->after('last_name');
        });

        EquifaxReport::each(function (EquifaxReport $report) {
            $report->update([
                'current_address' => Str::of($report->description)->after('-')->trim()->toString(),
            ]);
        });

        Schema::table('equifax_reports', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
