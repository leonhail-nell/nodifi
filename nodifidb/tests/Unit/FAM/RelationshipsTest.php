<?php

namespace Tests\Unit\FAM;

use App\Http\Helpers\Console;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Kind;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use Tests\TenancyTestCase;

class RelationshipsTest extends TenancyTestCase
{
    // See other Variables in Parent Class

    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database.
     */
    protected $databaseSetting;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = ['KindsTableSeeder'];

    // This runs every for testFunction
    public function setUp(): void
    {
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
    protected function init()
    {
        self::$assets = FactoryHelpers::makeResource('assets');
        self::$businesses = FactoryHelpers::makeResource('businesses');
        self::$expenses = FactoryHelpers::makeResource('expenses');
        self::$incomes = FactoryHelpers::makeResource('incomes');
        self::$liabilities = FactoryHelpers::makeResource('liabilities');
        self::$loans = FactoryHelpers::makeResource('loans');
        self::$people = FactoryHelpers::makeResource('people');
        self::$purchases = FactoryHelpers::makeResource('purchases');
        self::$references = FactoryHelpers::makeResource('references');
    }

    public function testStart()
    {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testAssetKind()
    {
        $kinds = Kind::find('10-3');

        $relation = self::$assets->kind()->associate($kinds);
        self::$assets->save();
        $inverse_relation = $kinds->with('assets')->find($relation->kind_id);

        $assertion = isset($relation->kind) && isset($inverse_relation->assets);

        if ($assertion) {
            Console::info('Asset:', false);
            Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
            Console::info('Kind:', false);
            Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
        }

        Console::assertion('Asset-Kind', $assertion, false);

        $this->assertTrue($assertion);
    }

    /*

        public function testBusinessKind()
        {
            $kinds = Kind::find(50);

            $relation = self::$businesses->kind()->associate($kinds);
            self::$businesses->save();
            $inverse_relation = $kinds->with('businesses')->find($relation->kind_id);

            $assertion = isset($relation->kind) && isset($inverse_relation->businesses);

            if ($assertion) {
                Console::info("Business:", false);
                Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
                Console::info("Kind:", false);
                Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            }

            Console::assertion("Business-Kind", $assertion, false);

            $this->assertTrue($assertion);
        }

        public function testExpenseKind()
        {
            $kinds = Kind::find(54);

            $relation = self::$expenses->kind()->associate($kinds);
            self::$expenses->save();
            $inverse_relation = $kinds->with('expenses')->find($relation->kind_id);

            $assertion = isset($relation->kind) && isset($inverse_relation->expenses);

            if ($assertion) {
                Console::info("Expense:", false);
                Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
                Console::info("Kind:", false);
                Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            }

            Console::assertion("Expense-Kind", $assertion, false);

            $this->assertTrue($assertion);
        }

        public function testIncomeKind()
        {
            $kinds = Kind::find(88);

            $relation = self::$incomes->kind()->associate($kinds);
            self::$incomes->save();
            $inverse_relation = $kinds->with('incomes')->find($relation->kind_id);

            $assertion = isset($relation->kind) && isset($inverse_relation->incomes);

            if ($assertion) {
                Console::info("Income:", false);
                Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
                Console::info("Kind:", false);
                Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            }

            Console::assertion("Income-Kind", $assertion, false);

            $this->assertTrue($assertion);
        }

        public function testLiabilityKind()
        {
            $kinds = Kind::find(117);

            $relation = self::$liabilities->kind()->associate($kinds);
            self::$liabilities->save();
            $inverse_relation = $kinds->with('liabilities')->find($relation->kind_id);

            $assertion = isset($relation->kind) && isset($inverse_relation->liabilities);

            if ($assertion) {
                Console::info("Liability:", false);
                Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
                Console::info("Kind:", false);
                Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            }

            Console::assertion("Liability-Kind", $assertion, false);

            $this->assertTrue($assertion);
        }

        public function testLoanKind()
        {
            $kinds = Kind::find(142);

            $relation = self::$loans->kind()->associate($kinds);
            self::$loans->save();
            $inverse_relation = $kinds->with('loans')->find($relation->kind_id);

            $assertion = isset($relation->kind) && isset($inverse_relation->loans);

            if ($assertion) {
                Console::info("Loan:", false);
                Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
                Console::info("Kind:", false);
                Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            }

            Console::assertion("Loan-Kind", $assertion, false);

            $this->assertTrue($assertion);
        }

        public function testPersonKind()
        {
            $kinds = Kind::find(148);

            $relation = self::$people->kind()->associate($kinds);
            self::$people->save();
            $inverse_relation = $kinds->with('people')->find($relation->kind_id);

            $assertion = isset($relation->kind) && isset($inverse_relation->people);

            if ($assertion) {
                Console::info("Person:", false);
                Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
                Console::info("Kind:", false);
                Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            }

            Console::assertion("Person-Kind", $assertion, false);

            $this->assertTrue($assertion);
        }

        public function testPurchaseKind()
        {
            $kinds = Kind::find(155);

            $relation = self::$purchases->kind()->associate($kinds);
            self::$purchases->save();
            $inverse_relation = $kinds->with('purchases')->find($relation->kind_id);

            $assertion = isset($relation->kind) && isset($inverse_relation->purchases);

            if ($assertion) {
                Console::info("Purchase:", false);
                Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
                Console::info("Kind:", false);
                Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            }

            Console::assertion("Purchase-Kind", $assertion, false);

            $this->assertTrue($assertion);
        }

        public function testReferenceKind()
        {
            $kinds = Kind::find(150);

            $relation = self::$references->kind()->associate($kinds);
            self::$references->save();
            $inverse_relation = $kinds->with('references')->find($relation->kind_id);

            $assertion = isset($relation->kind) && isset($inverse_relation->references);

            if ($assertion) {
                Console::info("Reference:", false);
                Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
                Console::info("Kind:", false);
                Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            }

            Console::assertion("Reference-Kind", $assertion, false);

            $this->assertTrue($assertion);
        }

        public function testParentChildrenKind()
        {
            $kinds = Kind::find(169);
            $relation = $kinds->with('parent','children')->find($kinds->id);

            $assertion = isset($relation->parent) && isset($relation->children);

            if ($assertion) {
                Console::info("Kind:", false);
                Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
            }

            Console::assertion("ParentChildren-Kind", $assertion, false);

            $this->assertTrue($assertion);
        }
    */

    // ************************************************************

    public function testEnd()
    {
        $this->end();
    }
}
