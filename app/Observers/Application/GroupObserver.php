<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Actions\Group\GenerateAvailableGroupSlug;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Lenders\Actions\CreateOnPanelLendersForGroup;
use App\Models\Application\Group;
use Illuminate\Support\Str;

class GroupObserver
{
    public function __construct(private GenerateAvailableGroupSlug $generateAvailableGroupSlug) {}

    public function saving(Group $group): void
    {
        if (blank($group->slug)) {
            $group->slug = $this->generateAvailableGroupSlug->__invoke(
                groupId: $group->id,
                desiredSlug: Str::of($group->name)
                    ->slug()
                    ->before('-pty')
                    ->before('-atf')
                    ->toString()
            );
        }
    }

    public function created(Group $group): void
    {
        app(CreateOnPanelLendersForGroup::class)->__invoke((string) $group->id);
    }

    public function saved(Group $group): void
    {
        if (! is_null($group->destination_group_id)) {
            return;
        }

        $group->platformDomains()->create([
            'platform_id' => Platform::CustomerPortal->id(),
        ]);

        if ($this->shouldCreatePartnerDomain($group)) {
            $group->platformDomains()->create([
                'platform_id' => Platform::IntroducerPortal->id(),
            ]);
        }
    }

    private function shouldCreatePartnerDomain(Group $group): bool
    {
        return in_array($group->crm, [
            Crm::NewCRM,
            Crm::NodifiCRM,
        ]);
    }
}
