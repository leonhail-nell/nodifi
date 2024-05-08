<?php

declare(strict_types=1);

use App\Models\Application\EquifaxReport;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equifax_reports', function (Blueprint $table) {
            $table->text('description')->nullable()->after('report_type');
        });

        EquifaxReport::all()
            ->each(fn ($report) => $report->update([
                'description' => $this->resolveDescription($report),
            ]));
    }

    private function resolveDescription(EquifaxReport $report): ?string
    {
        if (filled($report->file_number)) {
            return $report->file_number;
        }

        if (filled(data_get($report->form_request, 'fileNumber'))) {
            return data_get($report->form_request, 'fileNumber');
        }

        return vsprintf('%s %s%s', [
            trim($report->first_name) ?: trim($report->form_request['firstGivenName'] ?? ''),
            trim($report->last_name) ?: trim($report->form_request['familyName'] ?? ''),
            filled($report->current_address ?: $report->form_request['currentAddress'] ?? '') ? sprintf(' - %s', $report->current_address ?: $report->form_request['currentAddress'] ?? '') : null,
        ]);
    }
};
