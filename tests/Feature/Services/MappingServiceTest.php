<?php

namespace Tests\Feature\Services;

use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Nodifi\Mapping\Salesforce\Lists\RelationshipList;
use App\Nodifi\Services\MappingService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group SubmitApplication
 * @group SubmitApplicationDTO
 */
class MappingServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    protected function setUp(): void
    {
        parent::setUp();
    }

    /** @test */
    public function it_correctly_maps_child_parts()
    {
        $application = Application::factory()->commercialEntity()->create();

        App::make(MappingService::class, [
            'data' => [$application, ['1-2']],
        ])->runProcess();

        // dd($application->expenses()->count());
        $roleList = json_decode($application->mappingResults->first()->output, TRUE);
        dd(Arr::get($roleList, 'relationshipList'));
    }
}