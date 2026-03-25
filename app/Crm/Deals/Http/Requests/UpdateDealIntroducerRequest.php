<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use App\Enums\Leads\Source;
use App\Models\Application\Group;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateDealIntroducerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'source' => [
                'required',
                Rule::enum(Source::class),
            ],
            'introducerGroupId' => [
                'nullable',
                Rule::requiredIf(fn () => in_array(
                    $this->enum('source', Source::class),
                    [Source::ReferralPrivateIntroducer, Source::ReferralAssetFinanceExchange],
                )),
                'string',
                Rule::exists(Group::class, 'id'),
            ],
            'introducerUserId' => [
                'nullable',
                Rule::requiredIf(fn () => in_array(
                    $this->enum('source', Source::class),
                    [Source::ReferralPrivateIntroducer, Source::ReferralAssetFinanceExchange],
                )),
                'string',
                Rule::exists(User::class, 'id'),
            ],
            'introducerSupportUserId' => [
                'nullable',
                'string',
                Rule::exists(User::class, 'id'),
            ],
        ];
    }
}
