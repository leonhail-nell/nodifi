<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Laravel\Passport\RefreshToken;
use Laravel\Passport\Token;

class RevokePassportTokens implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(private User $user)
    {
    }

    public function __invoke()
    {
        $tokens = $this->user->tokens()->pluck('id');

        Token::whereIn('id', $tokens)->update(['revoked' => 1]);
        RefreshToken::whereIn('access_token_id', $tokens)->update(['revoked' => 1]);
    }
}
