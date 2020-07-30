<?php

namespace Tests;

use Tests\TenancyTestCase;

abstract class ResourcesTestCase extends TenancyTestCase
{
    // See other Variables in Parent Class

	/**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = null;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [];
    protected $tenantDomain;

    // This runs every for testFunction
    public function setUp(): void
    {
        parent::setUp();

        $this->tenantDomain = $this->domain;
    }

    // Add any one time initializations here
    protected function init() {}

    /**
        * ! test to be run by resources
        * ! Developer must define this and write its test process
        * @param res resource class found in config('models.tenants')
    */
    abstract function _tests($res);

    public function testStart() {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    // FAM
    public function testAddresses()   { $this->_tests('addresses');   }
    public function testApproles()    { $this->_tests('approles');    }
    public function testAssets()      { $this->_tests('assets');      }
    public function testBoxes()       { $this->_tests('boxes');       }
    public function testBusinesses()  { $this->_tests('businesses');  }
    public function testExpenses()    { $this->_tests('expenses');    }
    public function testGroups()      { $this->_tests('groups');      }
    public function testIncomes()     { $this->_tests('incomes');     }
    public function testLiabilities() { $this->_tests('liabilities'); }
    public function testLoans()       { $this->_tests('loans');       }
    public function testLocations()   { $this->_tests('locations');   }
    public function testOccupancies() { $this->_tests('occupancies'); }
    public function testPeople()      { $this->_tests('people');      }
    public function testPurchases()   { $this->_tests('purchases');   }
    public function testReferences()  { $this->_tests('references');  }
    public function testRoles()       { $this->_tests('roles');       }
    public function testKinds()       { $this->_tests('kinds');       }
    public function testUsers()       { $this->_tests('users');       }
    public function testValidations() { $this->_tests('validations'); }
    public function testVisas()       { $this->_tests('visas');       }

    // FLEX
    public function testFlows()         { $this->_tests('flows');         }
    public function testLayouts()       { $this->_tests('layouts');       }
    public function testComponents()    { $this->_tests('components');    }
    public function testSpaces()        { $this->_tests('spaces');        }
    public function testSubscriptions() { $this->_tests('subscriptions'); }
    public function testSteps()         { $this->_tests('steps');         }
    public function testFlowStatuses()  { $this->_tests('flow-statuses'); }
    public function testStepStatuses()  { $this->_tests('step-statuses'); }
    public function testBlocks()        { $this->_tests('blocks');        }
    public function testSettings()      { $this->_tests('settings');      }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }
}