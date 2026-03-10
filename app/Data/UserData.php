<?php

declare(strict_types=1);

namespace App\Data;

use App\Data\Groups\GroupData;
use App\User;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class UserData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $firstName,
        public ?string $lastName,
        public string $username,
        public string $email,
        public string $phone,
        #[DataCollectionOf(GroupData::class)]
        public DataCollection $groups,
        public UserSettingData $userSettings,
        public ?GroupData $defaultGroup,
        public UserFeatureData $features,
    ) {}

    public static function fromUser(User $user): UserData
    {
        /** @var \Spatie\LaravelData\DataCollection<\App\Data\Groups\GroupData> */
        $groups = GroupData::collect($user->groups, DataCollection::class);

        return new self(
            $user->id,
            (string) ($user->name ?: $user->username),
            $user->first_name,
            $user->last_name,
            (string) $user->username,
            $user->email,
            $user->phone ?? '',
            $groups,
            UserSettingData::from($user->userSetting),
            $user->defaultGroup ? GroupData::from($user->defaultGroup) : null,
            UserFeatureData::fromUser($user),
        );
    }
}
