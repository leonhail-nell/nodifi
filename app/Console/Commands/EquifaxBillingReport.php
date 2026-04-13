<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Equifax\Actions\BuildEquifaxBillingReport;
use App\Equifax\Mail\EquifaxBillingReportMailable;
use Carbon\CarbonInterface;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Throwable;

#[Signature('report:equifax-billing-report {start?} {end?}')]
#[Description('Generate a Monthly Equifax bill report.')]
class EquifaxBillingReport extends Command
{
    public function handle(BuildEquifaxBillingReport $report): int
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
            $this->sendMail($start, $end, $report($start, $end));
        } catch (Throwable $th) {
            Log::error('Generating "Equifax Billing Report" for date range {from} - {to}.', [
                'from' => $start,
                'to' => $end,
                'error' => $th->getMessage(),
            ]);

            $this->sendMail($start, $end);
        }

        return 0;
    }

    private function sendMail(CarbonInterface $start, CarbonInterface $end, string $csv = ''): void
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

    private function prepare(): array
    {
        $start = $this->argument('start')
            ? Date::parse($this->argument('start'))
            : Date::parse('first day of last month')->startOfDay();
        $end = $this->argument('end')
            ? Date::parse($this->argument('end'))
            : Date::parse('last day of last month')->endOfDay();

        Validator::validate([
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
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

        return [$start, $end];
    }
}
