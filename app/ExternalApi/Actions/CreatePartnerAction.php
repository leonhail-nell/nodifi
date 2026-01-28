<?php

declare(strict_types=1);

namespace App\ExternalApi\Actions;

use App\Enums\Crm;
use App\Enums\Platform;
use App\Models\Application\Group;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

final class CreatePartnerAction
{
    public function __invoke(
        Group $group,
        string $externalId,
        string $name,
    ): Group {
        $this->ensureValidContext($group, $externalId);

        return $group->partners()->forceCreate([
            'platform' => Platform::IntroducerPortal,
            'name' => $name,
            'active' => true,
            'crm' => null,
            ...(match ($group->crm) {
                Crm::MyCRM => ['mycrm_id' => $externalId],
                Crm::NodifiCRM => ['nodificrm_id' => $externalId],
                default => [],
            }),
        ])->load(['partnerPortalDomain', 'destinationGroup']);
    }

    protected function ensureValidContext(Group $group, string $externalId): void
    {
        Validator::make(
            ['externalId' => $externalId],
            [
                'externalId' => [
                    'required',
                    'string',
                    Rule::unique('groups', match ($group->crm) {
                        Crm::MyCRM => 'mycrm_id',
                        default => 'nodificrm_id',
                    })->where(fn (Builder $query) => $query->where([
                        'active' => true,
                        'destination_group_id' => $group->id,
                        'platform' => Platform::IntroducerPortal,
                    ])),
                ],
            ],
            [
                'externalId.unique' => 'This partner already exists for this broker.',
            ]
        )->validate();
    }
}
