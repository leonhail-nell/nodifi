<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Enums\Status;
use App\Equifax\Requests\EquifaxDownloadReportsCsvRequest;
use App\Exceptions\UserException;
use App\Nodifi\Money\Money;
use App\User;
use Illuminate\Support\Facades\Date;

class DownloadReportsCsvController
{
    public function __invoke(EquifaxDownloadReportsCsvRequest $request)
    {
        /** @var User $user */
        $user = $request->user();

        throw_unless(
            filled($user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        $equifaxReports = $user->defaultGroup->equifaxReports()
            ->whereBetween('created_at', [$request->input('dateFrom'), Date::parse($request->input('dateTo'))->endOfDay()])
            ->whereIn('status', [Status::Complete, Status::Failed])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->streamDownload(function () use ($equifaxReports) {
            $fh = fopen('php://output', 'w');

            throw_if(
                $fh === false,
                exception: new \RuntimeException('Failed to open output stream.'),
            );

            fputcsv($fh, [
                'Report Type',
                'Description',
                'Status',
                'Date Created',
                'Price',
                'Created By',
            ]);

            foreach ($equifaxReports as $report) {
                fputcsv($fh, [
                    $report->report_type->value,
                    $report->description,
                    $report->status->value,
                    Date::parse($report->created_at)->format('m/d/Y \\a\\t h:i a'),
                    $report->status === Status::Complete ? Money::make($report->price)->toDecimal() : '',
                    ($report->user->name ?? '').' - '.($report->user->email ?? ''),
                ]);
            }

            fclose($fh);
        }, "equifax-reports-{$request->input('dateFrom')}-{$request->input('dateTo')}.csv", [
            'Content-Type' => 'text/csv',
        ]);
    }
}
