<?php

declare(strict_types=1);

namespace App\Models\Application\Builders;

use App\Nodifi\Enum\Kyc\LookupStatus;
use App\Nodifi\Enum\RoleName;
use App\User;
use Illuminate\Database\Eloquent\Builder;

class KycLookupBuilder extends Builder
{
    public function forUser(User $user, ?int $owner): self
    {
        $this->unless(
            $user->hasRole(RoleName::Admin->value),
            fn () => $this->where('user_id', $user->id),
            fn () => $this
                ->with('owner:id,preferred_name,first_name,last_name,name,username')
                ->when($owner, fn () => $this->where('user_id', $owner))
        );

        return $this;
    }

    public function forEntity(?string $entity): self
    {
        $this->when($entity, fn () => $this->where('entity', 'like', "{$entity}%"));

        return $this;
    }

    public function forAbn(?string $abn): self
    {
        $this->when($abn, fn () => $this->where('abn', 'like', "{$abn}%"));

        return $this;
    }

    public function forAcn(?string $acn): self
    {
        $this->when($acn, fn () => $this->where('acn', 'like', "{$acn}%"));

        return $this;
    }

    public function forStatus(?string $status): self
    {
        $this->when(LookupStatus::tryFrom($status ?: ''), fn () => $this->where('status', $status));

        return $this;
    }
}
