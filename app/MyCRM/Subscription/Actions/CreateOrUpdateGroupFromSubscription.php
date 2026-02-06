<?php

declare(strict_types=1);

namespace App\MyCRM\Subscription\Actions;

use App\Actions\Group\UpdateGroupLogo;
use App\Enums\AuState;
use App\Enums\BrokerType;
use App\Enums\Crm;
use App\Models\Application\Group;
use App\MyCRM\Subscription\Data\Business;
use App\MyCRM\Subscription\Data\Subscription;
use Illuminate\Http\UploadedFile;

final readonly class CreateOrUpdateGroupFromSubscription
{
    const array SHOULD_CREATE_ENGAGEMENT = ['SPCB.001', 'SPCP.001', 'FSST.001'];

    const array USES_NODIFICRM = ['SPCB.001', 'SPCP.001', 'FSST.001'];

    public function __construct(private UpdateGroupLogo $updateGroupLogo) {}

    public function __invoke(Subscription $subscription): int
    {
        $group = $this->ensureGroupExists($subscription);

        $this->ensureGroupDataFilled($group, $subscription);

        // Save needs to happen prior to updating the group logo as we require the `slug` which is only
        // set on save
        $group->save();

        $this->ensureGroupLogoUpdated($group, $subscription->business);

        return (int) $group->id;
    }

    private function ensureGroupExists(Subscription $subscription): Group
    {
        $group = Group::firstOrNew(['mycrm_id' => $subscription->business->inboundPartnerId]);

        $group->settings->shouldCreateEngagement = in_array($subscription->business->servicePlanCode, self::SHOULD_CREATE_ENGAGEMENT, true);

        if (empty($group->settings->theme->primaryColour)) {
            $group->settings->theme->primaryColour = $subscription->business->brandingColor;
        }

        $group->settings->canSubmitCoPilot = true;

        return $group;
    }

    private function ensureGroupDataFilled(Group $group, Subscription $subscription): void
    {
        $group->fill([
            'mycrm_id' => $subscription->business->inboundPartnerId,
            'abn' => $subscription->business->abn,
            'name' => $subscription->business->registeredName
                ?: $subscription->business->partnerName
                ?: $subscription->business->legalBusinessName,
            'phone' => $subscription->business->phone,
            'email' => $subscription->business->email,
            'legal_name' => $subscription->business->legalBusinessName,
            'enterprise_id' => $subscription->business->loanMarket ? 'loanmarket' : ($subscription->business->enterpriseId ?: null),
            'can_own_applications' => true,
            'group_type' => 'Organisation',
            'address' => $subscription->address->streetAddress,
            'suburb' => $subscription->address->suburb,
            'state' => AuState::fromName($subscription->address->state),
            'postcode' => $subscription->address->postCode,
            'service_plan_name' => $subscription->business->servicePlanName,
            'service_plan_code' => $subscription->business->servicePlanCode,
            'broker_type' => BrokerType::fromMyCrmServicePlanCode($subscription->business->servicePlanCode ?: ''),
            'active' => $subscription->business->active,
        ]);

        if ($group->wasRecentlyCreated) {
            $group->fill([
                'crm' => in_array($subscription->business->servicePlanCode, self::USES_NODIFICRM, true) ? Crm::NodifiCRM : Crm::MyCRM,
                'aggregator_upfront_split' => $subscription->business->servicePlanCode === 'FSST.01' ? 10 : null,
            ]);
        }
    }

    private function ensureGroupLogoUpdated(Group $group, Business $business): void
    {
        if ($business->logoUrl) {
            $basename = basename($business->logoUrl);
            $tempFile = sys_get_temp_dir().DIRECTORY_SEPARATOR.$basename;

            $content = @file_get_contents($business->logoUrl);

            if ($content) {
                file_put_contents($tempFile, $content);
                $this->updateGroupLogo->__invoke(new UploadedFile($tempFile, $basename), $group);
            }
        }
    }
}
