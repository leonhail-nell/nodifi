<?php

namespace App\Console\Commands;

use App\Tenant;
use Carbon\CarbonInterface;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Stancl\Tenancy\Tenancy;

class BidDocumentReport extends Command
{
    protected $signature = 'report:bid-documents {--tenants=* : The tenants to run against. By default, this will run against Plan, Choice, Fast, and Loan Market.}
                                                 {--start=    : The start date. By default, this will run from the preceding Monday.}
                                                 {--end=      : The end date. By default, this will run to the preceding Sunday.}';

    protected $description = 'Generate a report of bid documents created.';

    protected string $path;

    protected $fh;

    public function __construct(protected Tenancy $tenancy)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        [$tenants, $start, $end] = $this->prepare();

        if (blank($tenants)) {
            $this->error('There are no tenants to run this report for.');

            return 1;
        }

        foreach ($tenants as $tenant) {
            /** @var \App\Tenant */
            $tenant = $this->tenancy->find($tenant);

            foreach ($this->report($tenant, $start, $end) as $record) {
                $this->writeCsv(array_merge([
                    $tenant->name,
                ], array_values((array) $record)));
            }
        }

        fclose($this->fh);

        foreach (config('reporting.bid-documents.recipients') ?: [] as $recipient) {
            Mail::raw(
                "Hello! Please see the attached report of bid documents generated between {$start->toFormattedDateString()} and {$end->toFormattedDateString()}",
                function (Message $message) use ($recipient) {
                    $message
                        ->to($recipient)
                        ->from('noreply+reporting@nodifi.com.au')
                        ->subject('Loan Market bid document report')
                        ->attach($this->path, [
                            'as' => basename($this->path),
                            'mime' => 'text/csv',
                        ]);
                }
            );
        }

        unlink($this->path);

        return 0;
    }

    /**
     * @return array<array, \Carbon\CarbonInterface, \Carbon\CarbonInterface>
     */
    private function prepare(): array
    {
        if (blank($tenants = $this->option('tenants'))) {
            foreach (['plan', 'choice', 'fast', 'loanmarket'] as $tenant) {
                try {
                    $tenants[] = $this->tenancy->model()
                        ->whereHas('domains', fn ($query) => $query->where('domain', "{$tenant}.nodifidata.com"))
                        ->id;
                } catch (Exception $e) {
                    // no-op; tenant doesn't exist
                }
            }
        }

        $start = $this->option('start') ?: Date::now()->startOfWeek()->subWeek();
        $end = $this->option('end') ?: $start->clone()->endOfWeek();

        $this->fh = fopen(
            $this->path = storage_path("bid-documents-{$start->toDateString()}-{$end->toDateString()}.csv"),
            'a'
        );

        $this->writeHeader();

        return [$tenants, $start, $end];
    }

    private function report(Tenant $tenant, CarbonInterface $start, CarbonInterface $end): array
    {
        return $tenant->run(function () use ($start, $end) {
            return DB::select(<<<'SQL'
                SELECT
                    b.id,
                    b.created_at AS `Bid Doc Run Date`,
                    u.username AS `Broker`,
                    g.name AS `Group`,
                    concat(p.first_name, ' ', p.last_name) AS `Applicant`,
                    b.client_lender_preference,
                    b.client_additional_payments,
                    b.client_settlement,
                    b.customer_priorities_ratings,
                    b.other_priorities,
                    bl.lender_name AS `Primary Lender`,
                    (
                        SELECT
                            blds.lender_name
                        FROM
                            bids bds
                            INNER JOIN bid_lenders blds ON blds.bid_id = bds.id
                        WHERE
                            bds.application_id = a.id
                            AND blds.lender_type = 'Alternative'
                        ORDER BY
                            blds.created_at DESC
                        LIMIT 1) AS `Alternative Lender`,
                    b.recommendation_cost,
                    b.recommendation_needs_objectives,
                    b.recommendation_other,
                    b.recommendation_priorities,
                    b.why_this_lender,
                    b.tmd_client_fit,
                    b.tmd_client_recommendation_reason,
                    b.tmd_client_recommendation_reason_other,
                    b.referral_partner_name,
                    b.file_url
                FROM
                    bids b
                    INNER JOIN bid_lenders bl ON bl.bid_id = b.id
                    INNER JOIN applications a ON a.id = b.application_id
                    INNER JOIN groups g ON g.id = a.group_id
                    INNER JOIN users u ON u.id = a.owner_user_id
                    LEFT JOIN calculations c ON c.application_id = a.id
                    INNER JOIN people p ON p.id = c.primary_applicant_id
                WHERE
                bl.lender_type = 'Primary'
                    AND b.created_at BETWEEN ? AND ?
SQL, [$start, $end]
            );
        });
    }

    private function writeHeader(): void
    {
        $this->writeCsv([
            'Tenant',
            'ID',
            'Bid Doc Run Date',
            'Broker',
            'Group',
            'Applicant',
            'client_lender_preference',
            'client_additional_payments',
            'client_settlement',
            'customer_priorities_ratings',
            'other_priorities',
            'Primary Lender',
            'Alternative Lender',
            'recommendation_cost',
            'recommendation_needs_objectives',
            'recommendation_other',
            'recommendation_priorities',
            'why_this_lender',
            'tmd_client_fit',
            'tmd_client_recommendation_reason',
            'tmd_client_recommendation_reason_other',
            'referral_partner_name',
            'file_url',
        ]);
    }

    private function writeCsv(array $row): void
    {
        fputcsv($this->fh, $row);
    }
}
