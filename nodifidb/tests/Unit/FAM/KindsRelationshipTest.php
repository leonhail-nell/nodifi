<?php

namespace Tests\Unit\FAM;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;

use App\Models\Application\Kind;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;

class KindsRelationshipTest extends TenancyTestCase
{
    // See other Variables in Parent Class

	/**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = 'retain';
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [];

    // This runs every for testFunction
    public function setUp(): void {
        parent::setUp();
    }

    private static $kinds;
    private static $assets;
    private static $businesses;
    private static $expenses;
    private static $incomes;
    private static $liabilities;
    private static $loans;
    private static $people;
    private static $purchases;
    private static $references;

    // Add any one time initializations here
    protected function init() {

        self::$kinds = new Kind();
        self::$assets = new Asset();
        self::$businesses = new Business();
        self::$expenses = new Expense();
        self::$incomes = new Income();
        self::$liabilities = new Liability();
        self::$loans = new Loan();
        self::$people = new Person();
        self::$purchases = new Purchase();
        self::$references = new Reference();


    }

    public function testStart() {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testAssetKind()
    {
        self::$kinds->record_type = 'assets';
        self::$kinds->save();

        $relation = self::$assets->kind()->associate(self::$kinds->find(self::$kinds->id));
        self::$assets->save();
        $inverse_relation = self::$kinds->with('assets')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->assets);

        Console::assertion("Asset-Kind", $assertion, false);

        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        $this->assertTrue($assertion);
    }

    public function testBusinessKind()
    {
        self::$kinds->record_type = 'businesses';
        self::$kinds->save();

        $relation = self::$businesses->kind()->associate(self::$kinds->find(self::$kinds->id));
        self::$businesses->save();
        $inverse_relation = self::$kinds->with('businesses')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->businesses);

        Console::assertion("Business-Kind", $assertion, false);

        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        $this->assertTrue($assertion);
    }

    public function testExpenseKind()
    {
        self::$kinds->record_type = 'expenses';
        self::$kinds->save();

        $relation = self::$expenses->kind()->associate(self::$kinds->find(self::$kinds->id));
        self::$expenses->save();
        $inverse_relation = self::$kinds->with('expenses')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->expenses);

        Console::assertion("Expense-Kind", $assertion, false);

        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        $this->assertTrue($assertion);
    }

    public function testIncomeKind()
    {
        self::$kinds->record_type = 'incomes';
        self::$kinds->save();

        $relation = self::$incomes->kind()->associate(self::$kinds->find(self::$kinds->id));
        self::$incomes->save();
        $inverse_relation = self::$kinds->with('incomes')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->incomes);

        Console::assertion("Income-Kind", $assertion, false);

        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        $this->assertTrue($assertion);
    }

    public function testLiabilityKind()
    {
        self::$kinds->record_type = 'liabilities';
        self::$kinds->save();

        $relation = self::$liabilities->kind()->associate(self::$kinds->find(self::$kinds->id));
        self::$liabilities->save();
        $inverse_relation = self::$kinds->with('liabilities')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->liabilities);

        Console::assertion("Liability-Kind", $assertion, false);

        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        $this->assertTrue($assertion);
    }

    public function testLoanKind()
    {
        self::$kinds->record_type = 'loans';
        self::$kinds->save();

        $relation = self::$loans->kind()->associate(self::$kinds->find(self::$kinds->id));
        self::$loans->save();
        $inverse_relation = self::$kinds->with('loans')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->loans);

        Console::assertion("Loan-Kind", $assertion, false);

        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        $this->assertTrue($assertion);
    }

    public function testPersonKind()
    {
        self::$kinds->record_type = 'people';
        self::$kinds->save();

        $relation = self::$people->kind()->associate(self::$kinds->find(self::$kinds->id));
        self::$people->save();
        $inverse_relation = self::$kinds->with('people')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->people);

        Console::assertion("Person-Kind", $assertion, false);

        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        $this->assertTrue($assertion);
    }

    public function testPurchaseKind()
    {
        self::$kinds->record_type = 'purchases';
        self::$kinds->save();

        $relation = self::$purchases->kind()->associate(self::$kinds->find(self::$kinds->id));
        self::$purchases->save();
        $inverse_relation = self::$kinds->with('purchases')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->purchases);

        Console::assertion("Purchase-Kind", $assertion, false);

        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        $this->assertTrue($assertion);
    }

    public function testReferenceKind()
    {
        self::$kinds->record_type = 'references';
        self::$kinds->save();

        $relation = self::$references->kind()->associate(self::$kinds->find(self::$kinds->id));
        self::$references->save();
        $inverse_relation = self::$kinds->with('references')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->references);

        Console::assertion("Reference-Kind", $assertion, false);

        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        $this->assertTrue($assertion);
    }


    // ************************************************************

    public function testEnd() {
        $this->end();
    }
}