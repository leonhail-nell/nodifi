<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Models\Application\Application;
use App\Models\Application\Part as ApplicationPart;
use App\Nodifi\Enum\Kinds\Part;

trait AssertsApplications
{
    protected function assertPart(
        Application $application,
        ApplicationPart $part,
        string $parentType,
        string $parentId,
        string $childType,
        string $childId,
        Part $kind,
        ?int $priority = null,
    ): void {
        $this->assertInstanceOf(ApplicationPart::class, $part);
        $this->assertEquals($childType, $part->child_partable_type);
        $this->assertEquals($parentType, $part->parent_partable_type);
        $this->assertEquals($childId, $part->child_partable_id);
        $this->assertEquals($parentId, $part->parent_partable_id);
        $this->assertEquals($application->id, $part->application_id);
        $this->assertEquals($kind->value, $part->kind_id);
        $this->assertEquals($priority, $part->priority);
    }
}
