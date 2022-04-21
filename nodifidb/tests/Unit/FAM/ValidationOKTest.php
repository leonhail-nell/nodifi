<?php

namespace Tests\Unit\FAM;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Box;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Kind;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use App\Models\Application\Validation;
use App\Nodifi\ValidationEngine\ValidationEngine;
use Resources;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ValidationOKTest extends TenantedTestCase
{
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        $this->application = FactoryHelpers::factory('applications')->create();
    }

    /**
     * @test
     * @dataProvider resourceProvider
     *
     * @param string $resourceName
     * @param class-string $resourceClass
     */
    public function it_validates_the_resource(string $resourceName, string $resourceClass)
    {
        if ($kinds = Kind::where('resource', $resourceName)->get()) {
            $kinds->each(function () use ($resourceClass, $resourceName) {
                $resource = new $resourceClass();
                $resource->kind()->associate(Resources::getRandomRecords('kinds', [
                    ['resource', $resourceName],
                    ['parent_kind_id', '<>', null],
                ]));

                $resource->application()->associate($this->application)->save();
            });
        } else {
            $resource = new $resourceClass();
            $resource->application()->associate($this->application)->save();
        }

        ValidationEngine::validateResource($this->application, $resourceName);

        $this->assertTrue(Validation::where([
            'rule_resource' => $resourceName,
            ['status', '!=', ValidationEngine::status200()],
        ])->doesntExist());
    }

    public function resourceProvider(): iterable
    {
        yield 'Address' => ['addresses', Address::class, 'addresses'];
        yield 'Asset' => ['assets', Asset::class, 'assets'];
        yield 'Box' => ['boxes', Box::class, 'box'];
        yield 'Business' => ['businesses', Business::class, 'businesses'];
        yield 'Expense' => ['expenses', Expense::class, 'expenses'];
        yield 'Income' => ['incomes', Income::class, 'incomes'];
        yield 'Liability' => ['liabilities', Liability::class, 'liabilities'];
        yield 'Loan' => ['loans', Loan::class, 'loan'];
        yield 'Occupancy' => ['occupancies', Occupancy::class, 'occupancies'];
        yield 'Part' => ['parts', Part::class, 'parts'];
        yield 'People' => ['people', Person::class, 'people'];
        yield 'Purchase' => ['purchases', Purchase::class, 'purchases'];
        yield 'Reference' => ['references', Reference::class, 'references'];
    }
}
