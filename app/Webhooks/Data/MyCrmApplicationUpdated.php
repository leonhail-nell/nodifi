<?php

declare(strict_types=1);

namespace App\Webhooks\Data;

use App\Data\Data;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;

class MyCrmApplicationUpdated extends Data
{
    public function __construct(
        public readonly string $id,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            id: $application->id
        );
    }

    public function toArray(): array
    {
        return [
            'action' => 'application.updated',
            'resource' => [
                'id' => $this->id,
                'type' => 'application',
                'url' => route('api:v1:applications.read', $this->id),
            ],
            'date' => Date::now()->toJSON(),
        ];
    }
}
