<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ResourcesTest extends TestCase
{
    #[Test]
    public function it_can_fetch_related_aliases(): void
    {
        config(['models.tenants.related.class' => Related::class]);

        $this->assertEqualsCanonicalizing([
            'owner' => 'owner',
            'flow-statuses' => 'flowStatuses',
        ], Resources::getRelatedAliases('related'));
    }
}

class Related extends Model
{
    public function getRelated()
    {
        return [
            'owner' => null,
            'flowStatuses' => 'flow-statuses',
        ];
    }
}
