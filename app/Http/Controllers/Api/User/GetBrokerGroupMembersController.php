<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Data\Users\BrokerGroupMember;
use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request as OpenApiRequest;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GetBrokerGroupMembersController extends Controller
{
    #[Operation('Get Broker Group Members')]
    #[Tag('Users')]
    #[OpenApiRequest([
        'groupId' => '138485991667662848',
    ])]
    #[Response(BrokerGroupMember::class)]
    public function __invoke(Request $request)
    {
        $this->validate($request, [
            'groupId' => [
                'required',
                Rule::exists(Group::class, 'id'),
            ],
        ]);

        $this->authorize(
            'view',
            $group = Group::find($request->groupId)
        );

        return BrokerGroupMember::collection(
            User::forGroup($group->id)
                ->whereHas('userSetting', function ($query) {
                    $query->where('show_on_website', 1);
                })
                ->get()
        );
    }
}
