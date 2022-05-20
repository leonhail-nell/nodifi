<?php

namespace App\Nodifi\Lixi;

use App\Nodifi\Lixi\Resources\Package;
use App\Nodifi\Lixi\Resources\Package\Content\Application;

class LixiPackage
{
    public Package $package;

    public array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;

        $this->package = new Package(
            data_get($this->payload, 'Package')
        );
    }

    public function application(): Application
    {
        return $this->package->content->application;
    }

    /**
     * @return \App\Nodifi\Lixi\Resources\Package\Attachment[]
     */
    public function attachments(): array
    {
        if (! $attachments = data_get($this->package, 'attachment')) {
            return [];
        }

        return $attachments;
    }
}
