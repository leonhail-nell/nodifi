<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\Mail\EquifaxBillingReportMailable;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Money\Money;
use App\Tenant;
use App\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EquifaxBillingReport extends Command
{
    protected $signature = 'report:equifax-billing-report {start?} {end?}';

    protected $description = 'Generate a Monthly Equifax bill report.';

    protected Tenant $tenant;

    public function handle(): int
    {
        Log::info('Running command {class} at {date}.', [
            'class' => self::class,
            'date' => now(),
        ]);

        [$start, $end] = $this->prepare();

        Log::info('Generating "Equifax Billing Report" for date range {from} - {to}.', [
            'from' => $start,
            'to' => $end,
        ]);

        try {
            $this->sendMail($start, $end, $this->report($start, $end));
        } catch (\Throwable $th) {
            Log::error('Generating "Equifax Billing Report" for date range {from} - {to}.', [
                'from' => $start,
                'to' => $end,
                'error' => $th->getMessage(),
            ]);

            $this->sendMail($start, $end);
        }

        return 0;
    }

    public function report(Carbon $start, Carbon $end): string
    {
        $equifaxReports = EquifaxReport::whereNot('report_type', ReportType::ScoreSeeker)
            ->whereNot('user_id', User::firstWhere('username', 'developer')?->id)
            ->where('status', Status::Complete)
            ->whereBetween('created_at', [$start, $end])
            ->orderByDesc('created_at')
            ->get();

        return $this->arrayToCsv(collect($equifaxReports)->map(function ($equifaxReport) {
            $name = Str::of("{$equifaxReport->user?->first_name} {$equifaxReport->user?->last_name}")->toString();
            $brokerName = filled($name) ? vsprintf('%s - %s', [
                $name,
                $equifaxReport->user?->email,
            ]) : $equifaxReport->user?->email;

            return [
                $equifaxReport->id,
                $equifaxReport->user?->mycrm_id,
                $equifaxReport->description,
                $equifaxReport->user?->username,
                $brokerName,
                $equifaxReport->equifax_id,
                $equifaxReport->report_type->value,
                getCurrentTenant(),
                Money::make($equifaxReport->price ?: 0)->getAmount()->toBigDecimal()->multipliedBy(100)->toInt(),
                $equifaxReport->created_at?->toDateTimeString(),
            ];
        }));
    }

    private function sendMail(Carbon $start, Carbon $end, string $csv = ''): void
    {
        if (filled($to = array_filter(config('mail.to.equifax_reporting.billing_to')))) {
            $cc = array_filter(config('mail.to.equifax_reporting.billing_cc'));

            Log::info('Generated "Equifax Billing Report". Mailing report to "{to}" and CC "{cc}".', [
                'report' => $csv,
                'to' => implode(', ', $to),
                'cc' => implode(', ', $cc),
            ]);

            $mail = Mail::to($to);

            if (filled($cc)) {
                $mail->cc($cc);
            }

            $mail->send(new EquifaxBillingReportMailable(
                csv: $csv,
                startDate: $start,
                fileName: "equifax_lmgaf_{$start->format('Ymd')}_to_{$end->format('Ymd')}.csv"
            ));
        }
    }

    private function arrayToCsv(Collection $records, bool $addHeader = true): string
    {
        $stream = fopen('php://temp', 'r+');
        $header = [
            'credit_check_id',
            'family_id',
            'client_name',
            'username',
            'broker_name',
            'equifax_id',
            'report_type',
            'nodifi_tenant',
            'price',
            'date',
        ];

        if ($stream) {
            if ($addHeader) {
                fputcsv($stream, $header);
            }

            $records->each(fn ($r) => fputcsv($stream, $r));
            rewind($stream);
            $csv = stream_get_contents($stream);
            fclose($stream);

            return $csv ?: '';
        }

        return '';
    }

    private function prepare(): array
    {
        Validator::validate([
            'start' => $this->input->getArgument('start'),
            'end' => $this->input->getArgument('end'),
        ], [
            'start' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:dateTo',
                'before_or_equal:today',
            ],
            'end' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
                'after_or_equal:dateFrom',
            ],
        ]);

        $start = Carbon::parse($this->input->getArgument('start') ?: (new Carbon('first day of last month'))->startOfDay());
        $end = Carbon::parse($this->input->getArgument('end') ?: (new Carbon('last day of last month'))->endOfDay());

        return [$start, $end];
    }
}
