<?php

namespace App\Http\Helpers\Business;

use Illuminate\Database\Eloquent\Model;

class RuleReader
{

    protected $actor;
    protected $target;
    protected $ruleBag;
    //
    protected $attributes;

    public function init($ruleBag = [], Model $actor)
    {
        $this->actor   = $actor;
        $this->ruleBag = $ruleBag;

        $this->attributes = request()->all()['data']['attributes'];

        return $this;
    }

    public function allow()
    {
        dd($this->attributes);
        dd($this->ruleBag);
    }
}
