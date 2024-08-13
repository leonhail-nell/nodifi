<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class MeService extends Service
{
    protected $name = 'me';

    protected $allowedActions = ['index'];

    private $process;

    private $processData;

    public function process($name, ...$args)
    {
        $this->process = $name;
        $this->processData = $args;

        return $this;
    }

    // * Query
    protected function runService()
    {
        $process = $this->process;

        if (empty($process)) {
            abort(404, 'MeService Process not set');
        } elseif (! method_exists($this, $process)) {
            abort(404, "MeService Process [{$process}] not defined");
        }

        $this->$process();
    }

    private function authMe()
    {
        $authUser = $this->data();

        if (empty($authUser)) {
            abort(403, 'You are not authenticated.');
        }

        return $authUser;
    }

    private function filterMyself()
    {
        $query = array_pop($this->processData);

        return $query->where('id', $this->authMe()->id);
    }
}
