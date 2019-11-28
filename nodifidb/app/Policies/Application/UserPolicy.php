<?php

namespace App\Policies\Application;

use App\Http\Helpers\Business\RuleReader\ModelActions;
use App\Models\Application\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Config;

class UserPolicy
{

    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    protected $ruleReader;

    public function __construct()
    {
        $this->ruleReader = new ModelActions();
    }

    public function create(User $user)
    {
        $ruleBag = Config::get('business.rules.permissions.user.create.user');

        return $this->ruleReader->init($ruleBag, $user)->allow();
    }


}
