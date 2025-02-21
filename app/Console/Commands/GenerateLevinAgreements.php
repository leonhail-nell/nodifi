<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Models\Application\ReferralHubAgreementTerms;
use App\ReferralHubs\Actions\Agreement\GenerateReferralHubAgreementDocument;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Stancl\Tenancy\Concerns\HasATenantArgument;
use Stancl\Tenancy\Concerns\TenantAwareCommand;
use stdClass;

final class GenerateLevinAgreements extends Command
{
    use HasATenantArgument, TenantAwareCommand;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate-levin-agreements {tenant} {--groupId=} {--table=tmp_afx_fees_levin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates referral hub agreements from exported Levin data through an expected tmp table on the tenant.';

    public function __construct(
        private readonly GenerateReferralHubAgreementDocument $generateReferralHubAgreementDocument,
    ) {
        parent::__construct();
    }

    public function handle()
    {
        $this->checkTenantHasRequirements($table = $this->option('table') ?: 'tmp_afx_fees_levin');

        $this->info('Generating referral hub agreements from Levin export data.');

        DB::table($table)
            ->get()
            ->when(
                filled($groupId = $this->option('groupId')),
                fn (Collection $collection): Collection => $collection->filter(fn (stdClass $row) => $row->group_id === $groupId)->values()
            )
            ->each(
                $this->createLevinAgreements(...)
            );
    }

    private function checkTenantHasRequirements(string $table): void
    {
        $lmgafReferralHub = ReferralHub::triggerAssisterSubmission()
            ->supportsCoPilot()
            ->first();

        $terms = $lmgafReferralHub?->terms()->mostRecent()->first() ?: ReferralHubAgreementTerms::default()->first();

        match (true) {
            ! DB::getSchemaBuilder()->hasTable($table) => $this->fail('No Levin export data found in tenant database.'),
            is_null($lmgafReferralHub) => $this->fail('Referral hub not found.'),
            is_null($lmgafReferralHub->group->groupAppManagers()->first()) => $this->fail('Hub requires at least one group app manager.'),
            is_null($terms) => $this->fail('Unable to load referral hub terms.'),
            default => null,
        };
    }

    /**
     * Create referral hub agreements from Levin export data.
     */
    private function createLevinAgreements(stdClass $row): void
    {
        $group = Group::firstWhere('id', $row->group_id) ?: Group::firstWhere('name', $row->name);

        if (is_null($group)) {
            $this->error("Group: {$row->name} could not be found with id: {$row->group_id}");

            return;
        }

        if (is_null($group->referralAgreementExecutors()->first())) {
            $this->error("Group: {$row->name} with id: {$row->group_id} requires a referral agreement executor to be set");

            return;
        }

        $lmgafReferralHub = ReferralHub::triggerAssisterSubmission()
            ->supportsCoPilot()
            ->firstOrFail();

        $this->createNewAgreement(
            $lmgafReferralHub,
            $group,
            $this->calculatePercentageFees($row->tnf_split, $group->name),
            $this->calculatePercentageFees($row->copilot_split, $group->name)
        );
    }

    /**
     * Create a new agreement for the given group.
     *
     * @param  array<PercentageFeeData>  $tickFlickPercentageFees
     * @param  array<PercentageFeeData>  $coPilotPercentageFees
     */
    private function createNewAgreement(ReferralHub $referralHub, Group $referringGroup, array $tickFlickPercentageFees, array $coPilotPercentageFees): void
    {
        if ($referralHubAgreement = ReferralHubAgreement::forHubAndGroup($referralHub, $referringGroup)
            ->latest()
            ->first()
        ) {
            if ($this->newAgreementExists($referralHubAgreement, $tickFlickPercentageFees[0]->amount, $coPilotPercentageFees[0]->amount)) {
                $this->info("New agreement for {$referringGroup->name} already exists");

                return;
            }

            $hubOwner = $referralHub->group->groupAppManagers()->first();

            $referralHubAgreement->forceFill([
                'terminated_at' => now(),
                'terminated_by_id' => $hubOwner?->id,
            ])->save();
        }

        $terms = $referralHub->terms()->mostRecent()->first() ?: ReferralHubAgreementTerms::default()->first();
        $executor = $referringGroup->referralAgreementExecutors()->first();

        /** @var ReferralHubAgreement $referralHubAgreement */
        $referralHubAgreement = $referralHub->agreements()->create([
            'group_id' => $referringGroup->id,
            'referral_hub_agreement_terms_id' => $terms?->id,
            'rendered_terms' => $terms?->rendered(
                broker: $referralHub,
                referrer: $referringGroup,
            ),
            'created_by_id' => $executor->id,
            'executed_by_id' => $executor->id,
            'executed_at' => Date::now(),
        ]);

        collect($referralHub->loan_types)->map(
            fn (ReferralHubLoanType $loanType) => $referralHubAgreement->fees()->create([
                'referral_hub_agreement_id' => $referralHubAgreement->id,
                'loan_type' => $loanType,
                'fee_type' => ReferralHubFeeType::Percentage,
                'flat_fees' => null,
                'percentage_fees' => $loanType === ReferralHubLoanType::CommercialAssetCopilot
                    ? $coPilotPercentageFees
                    : $tickFlickPercentageFees,
            ])
        );

        $this->generateReferralHubAgreementDocument->__invoke($referralHubAgreement);

        $this->info("Successfully created new agreement for {$referringGroup->name}");
    }

    /**
     * @return array<PercentageFeeData>
     */
    private function calculatePercentageFees(string $splitPercentage, string $groupName): array
    {
        if (! str_contains($splitPercentage, '%')) {
            $this->error("{$splitPercentage} is not formatted correctly on {groupName}");
        }

        $splitPercentage = (float) rtrim($splitPercentage, '%');

        return [
            new PercentageFeeData($splitPercentage),
        ];
    }

    private function newAgreementExists(ReferralHubAgreement $referralHubAgreement, float $tickFlickPercentage, float $coPilotPercentage): bool
    {
        return $referralHubAgreement->fees->every(
            fn (ReferralHubAgreementFee $fee) => $fee->loan_type === ReferralHubLoanType::CommercialAssetCopilot
                ? $fee->percentage_fees?->first()?->amount === $coPilotPercentage
                : $fee->percentage_fees?->first()?->amount === $tickFlickPercentage
        );
    }
}
