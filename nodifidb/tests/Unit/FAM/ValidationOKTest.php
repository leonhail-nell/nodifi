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

    protected function setUp():void
    {
        parent::setUp();

        $this->application = FactoryHelpers::factory('applications')->create();
    }

    /**
     * @test
     * @dataProvider resourceProvider
     *
     * @param class-string $resourceClass
     * @param string $resourceName
     */
    public function it_validates_the_resource(string $resourceClass, string $resourceName)
    {
        if ($kinds = Kind::where('resource', $resourceName)->get()) {
            $kinds->each(function () use ($resourceClass, $resourceName) {
                tap($resourceClass::make(), function ($resource) use ($resourceName) {
                    $resource->kind()->associate(Resources::getRandomRecords('kinds', [
                        ['resource', $resourceName],
                        ['parent_kind_id', '<>', null],
                    ]));

                    $resource->application()->associate($this->application);
                    $resource->save();
                });
            });
        } else {
            $resourceClass::make()->application()->associate($this->application)->save();
        }

        ValidationEngine::validateResource($this->application, $resourceName);

        $this->assertTrue(Validation::where([
            'rule_resource' => $resourceName,
            ['status', '!=', ValidationEngine::status200()],
        ])->doesntExist());
    }

    public function resourceProvider(): iterable
    {
        yield 'Addresses' => [Address::class, 'addresses'];
        yield 'Assets' => [Asset::class, 'assets'];
        yield 'Boxes' => [Box::class, 'boxes'];
        yield 'Businesses' => [Business::class, 'businesses'];
        yield 'Expenses' => [Expense::class, 'expenses'];
        yield 'Incomes' => [Income::class, 'incomes'];
        yield 'Liabilities' => [Liability::class, 'liabilities'];
        yield 'Loans' => [Loan::class, 'loans'];
        yield 'Occupancies' => [Occupancy::class, 'occupancies'];
        yield 'Parts' => [Part::class, 'parts'];
        yield 'People' => [Person::class, 'people'];
        yield 'Purchases' => [Purchase::class, 'purchases'];
        yield 'References' => [Reference::class, 'references'];
    }
}
