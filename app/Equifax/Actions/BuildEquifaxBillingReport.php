<?php

declare(strict_types=1);

namespace App\Equifax\Actions;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Money\Money;
use App\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class BuildEquifaxBillingReport
{
    public function __invoke(CarbonInterface $start, CarbonInterface $end): string
    {
        $equifaxReports = EquifaxReport::whereNot('report_type', ReportType::ScoreSeeker)
            ->whereNot('user_id', User::firstWhere('username', 'developer')?->id)
            ->where('status', Status::Complete)
            ->whereBetween('created_at', [$start, $end])
            ->orderByDesc('created_at')
            ->with('user')
            ->select([
                'id',
                'user_id',
                'description',
                'equifax_id',
                'report_type',
                'price',
                'created_at',
            ])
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
}
