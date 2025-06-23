<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\IntroducerUserPivot;

class IntroducerUserPivotObserver
{
    public function creating(IntroducerUserPivot $pivot): void
    {
        IntroducerUserPivot::where('user_id', $pivot->user_id)->delete();
    }

    public function created(IntroducerUserPivot $pivot): void
    {
        $pivot->user?->introducerGroup()->associate($pivot->group_id)->save();
    }
}
