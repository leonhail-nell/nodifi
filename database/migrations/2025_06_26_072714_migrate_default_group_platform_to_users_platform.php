<?php

declare(strict_types=1);

use App\User;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        User::withWhereHas('defaultGroup:id,platform')->each(fn (User $user) => $user->update([
            'platform' => $user->defaultGroup->platform,
        ]));
    }
};
