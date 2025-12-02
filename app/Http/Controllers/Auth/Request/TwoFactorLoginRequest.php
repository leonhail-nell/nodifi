<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth\Request;

use App\Actions\Fortify\TwoFactorHandlers\ResolveTwoFactorHandlerForUser;
use Laravel\Fortify\Http\Requests\TwoFactorLoginRequest as RequestsTwoFactorLoginRequest;

class TwoFactorLoginRequest extends RequestsTwoFactorLoginRequest
{
    public function __construct(
        private ResolveTwoFactorHandlerForUser $twoFactorHandler,
    ) {}

    public function hasValidCode()
    {
        return $this->code && tap(
            $this
                ->twoFactorHandler
                ->__invoke($this->challengedUser())
                ->verify($this->challengedUser(), $this->input('code')),
            function ($result) {
                if ($result) {
                    $this->session()->forget('login.id');
                }
            }
        );
    }
}
