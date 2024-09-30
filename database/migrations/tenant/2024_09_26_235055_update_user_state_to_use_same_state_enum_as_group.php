<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\User;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        $users = User::whereNotNull('state')->get();

        foreach ($users as $user) {
            if (is_null(AuState::tryFrom($user->state))) {
                $user->update([
                    'state' => AuState::fromName($user->state)->value,
                ]);
            }
        }
    }
};
