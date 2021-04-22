<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class GreetingService extends Service
{
    protected $name = 'greet';

    // * Query
    // protected function runService()
    // {
        // if (config('app.env') != 'local') return;

    //     $greeting = $this->data();
    //     $name = $this->paramValue() ?? 'there';

    //     dd("$greeting $name.");
    // }

    // * Route
    // protected function runService()
    // {
    //     if (config('app.env') != 'local') return;

    //     $data = $this->data();

    //     $greeting = $data['greeting'] ?? "Hello";
    //     $name = $data['name'] ?? "there";

    //     dd("$greeting $name.");
    // }

    // * Both Query and Route
    protected function runService() {

        if (config('app.env') != 'local') return;

        if ($this->isQueryService()) {
            $this->runQueryService();
        }
        else {
            $this->runRouteService();
        }
    }

    private function runQueryService() {

        $greeting = $this->data();
        $name = $this->paramValue() ?? 'there';

        $this->greet($greeting, $name, 'Query');
    }

    private function runRouteService() {

        $data = $this->data();

        $greeting = $data['greeting'] ?? "Hello";
        $name = $data['name'] ?? "there";

        $this->greet($greeting, $name, 'Route');
    }

    private function greet($greeting, $name, $source) {
        dd("$greeting $name. I'm a $source service!");
    }
}