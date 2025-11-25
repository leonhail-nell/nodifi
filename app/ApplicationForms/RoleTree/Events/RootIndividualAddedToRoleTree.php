<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Events;

use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Models\Application\Person;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use InvalidArgumentException;

class RootIndividualAddedToRoleTree
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Person $person;

    public function __construct(
        public Application $application,
        public Part $part,
    ) {
        throw_if(
            is_null($part->child) || ! $part->child instanceof Person,
            new InvalidArgumentException('Part child must be a Person instance.')
        );

        $this->person = $part->child;
    }
}
