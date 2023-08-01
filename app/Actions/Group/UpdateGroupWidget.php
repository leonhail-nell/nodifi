<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Enums\Widget\Target;
use App\Http\Requests\Pages\Settings\UpdateGroupWidgetRequest;
use App\Models\Application\Group;

class UpdateGroupWidget
{
    public function __invoke(UpdateGroupWidgetRequest $request, Group $group)
    {
        $group->settings->widget->originationFee = $request->origination_fee;
        $group->settings->widget->customerDiscountRate = $request->customer_discount_rate;
        $group->settings->widget->target = Target::fromValue($request->target);

        $group->save();
    }
}
