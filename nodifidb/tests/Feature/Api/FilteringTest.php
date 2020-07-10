<?php

namespace Tests\Feature\Api;

use Tests\Feature\Api\TestCase;
use App\Http\Helpers\Console;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Exception;

class FilteringTest extends TestCase
{
    protected $keepTestData = false;

    // FAM
    public function testAddresses()   { $this->runFilterTest('addresses');   }
    public function testApproles()    { $this->runFilterTest('approles');    }
    public function testAssets()      { $this->runFilterTest('assets');      }
    public function testBoxes()       { $this->runFilterTest('boxes');       }
    public function testBusinesses()  { $this->runFilterTest('businesses');  }
    public function testExpenses()    { $this->runFilterTest('expenses');    }
    public function testGroups()      { $this->runFilterTest('groups');      }
    public function testIncomes()     { $this->runFilterTest('incomes');     }
    public function testLiabilities() { $this->runFilterTest('liabilities'); }
    public function testLoans()       { $this->runFilterTest('loans');       }
    public function testLocations()   { $this->runFilterTest('locations');   }
    public function testOccupancies() { $this->runFilterTest('occupancies'); }
    public function testPeople()      { $this->runFilterTest('people');      }
    public function testPurchases()   { $this->runFilterTest('purchases');   }
    public function testReferences()  { $this->runFilterTest('references');  }
    public function testRoles()       { $this->runFilterTest('roles');       }
    public function testKinds()       { $this->runFilterTest('kinds');       }
    public function testUsers()       { $this->runFilterTest('users');       }
    public function testValidations() { $this->runFilterTest('validations'); }
    public function testVisas()       { $this->runFilterTest('visas');       }

    // FLEX
    public function testFlows()         { $this->runFilterTest('flex.flows');         }
    public function testLayouts()       { $this->runFilterTest('flex.layouts');       }
    public function testComponents()    { $this->runFilterTest('flex.components');    }
    public function testSpaces()        { $this->runFilterTest('flex.spaces');        }
    public function testSubscriptions() { $this->runFilterTest('flex.subscriptions'); }
    public function testSteps()         { $this->runFilterTest('flex.steps');         }
    public function testFlowStatuses()  { $this->runFilterTest('flex.flow-statuses'); }
    public function testStepStatuses()  { $this->runFilterTest('flex.step-statuses'); }
    public function testBlocks()        { $this->runFilterTest('flex.blocks');        }
    public function testSettings()      { $this->runFilterTest('flex.settings');      }

    public function testFinished() {
        $this->cleanUp();
        $this->assertTrue(true);
    }

    private function runFilterTest($resource) {
        $filterBy = $this->buildFilters($resource);

        $resource = explode('.', $resource);
        $this->assertTrue($this->filterTest($resource[count($resource) - 1], $filterBy));
    }

    private function buildFilters($resourceName)
    {
        $resourceClass = config("models.tenants.$resourceName");
        $fields = $this->getRandFields($resourceName, $resourceClass);

        factory($resourceClass, 5)->create();
        $data = $resourceClass::all();

        $filters = [];
        foreach($fields as $field) {
            $randRow = rand(1, 3);
            while($randRow > 0) {
                $filters[$field][] = $data[$randRow--]->$field;
            }
        }

        return $filters;
    }

    private function getRandFields($resourceName, $resourceClass)
    {
        $blacklist = config("tests.feature.api.filtering.blacklist.$resourceName");

        $fields = Schema::getColumnListing((new $resourceClass)->getTable());
        $fields = array_values(array_filter($fields, function($field) use ($blacklist) {
            return isset($blacklist) && in_array($field, $blacklist) ? false : true;
        }));

        $fieldCount = 2;/* rand(1, 3); */
        $randomFields = [];
        for ($count = 1; $count <= $fieldCount; $count++) {
            $randomFields[] = $fields[rand(0, count($fields) - 1)];
        }

        return $randomFields;
    }

    private function filterTest($resourceName, $filterBy)
    {
        $response = $this->filter($resourceName, $filterBy);
        try {
            $data = json_decode($response->content())->data;
        } catch(\Exception $ex) {
            Console::warning($response->content());
        }

        $status = 'passing';
        $debugData = [];

        foreach ($data as $row)
        {
            $debugValues['id'] = $row->id;
            $attributes = $row->attributes;

            foreach ($filterBy as $field => $values)
            {
                if ($field !== 'id' && !isset($attributes->$field)) {
                    dump('Field not Found / Null: ' . $field, 'In Attributes:', $attributes);
                    return false;
                }

                $debugValues[$field] = ($field != 'id') ? $attributes->$field : $row->id;

                if (!in_array($debugValues[$field], $values)) {
                    $status = 'failing';
                }
            }

            $debugData[] = $debugValues;
        }

        $assertion = ($status == 'passing') ? true : false;

        Console::assertion("Filtering Call", $assertion);
        Console::info("Queried Data:");
        dump($debugData);
        Console::info("");

        return $assertion;
    }
}
