<?php

declare(strict_types=1);

namespace App\Data;

use App\User;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class UserData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $username,
        public string $email,
        #[DataCollectionOf(GroupData::class)]
        public DataCollection $groups,
        public UserSettingData $userSettings,
    ) {
    }

    public static function fromUser(User $user): UserData
    {
        /** @var \Spatie\LaravelData\DataCollection<\App\Data\GroupData> */
        $groups = GroupData::collection($user->groups);

        return new self(
            $user->id,
            $user->name,
            $user->username,
            $user->email,
            $groups,
            UserSettingData::from($user->userSetting),
        );
    }
}
