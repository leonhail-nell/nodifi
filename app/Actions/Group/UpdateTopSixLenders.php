<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Http\Requests\Pages\Settings\UpdateGroupTopSixLendersRequest;
use App\Models\Application\Group;
use Illuminate\Support\Arr;

class UpdateTopSixLenders
{
    public function __invoke(UpdateGroupTopSixLendersRequest $request, Group $group)
    {
        $group->settings->lenders->topSix = Arr::pluck($request->input('lenders'), 'name');

        $group->save();
    }
}
