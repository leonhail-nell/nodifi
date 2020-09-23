<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Business;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use App\Role;
use App\Models\Application\Kind;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Expense;
use App\Models\Application\Purchase;
use App\Models\Application\Box;
use App\Models\Application\Reference;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Models\Flex\StepStatus;
use App\Nodifi\ValidationEngine\ValidationEngine;


class DaveTestController extends Controller
{

    /**
     * Basic examples for showing relationships
     *
     * @return Response
     */
    public function index()
    {
		
        ////////////////////////////////////////////////////
        // create records
        ////////////////////////////////////////////////////

        // reference data

        $this->createRoles();
        $this->createKinds();

        // primary objects

        $this->createApplications();
        $this->createLoans();
        $this->createPeople();
        $this->createBusinesses();
        $this->createReferences();

        // secondary objects

        $this->createAddresses();
        $this->createOccupancies();
        $this->createPurchases();
        $this->createBoxes();

        // financial objects

        $this->createAssets();
        $this->createLiabilities();
        $this->createIncomes();
        $this->createExpenses();

        ////////////////////////////////////////////////////
        // test relationships
        ////////////////////////////////////////////////////

        // fetch records

        $kindCompany     = Kind::where('name', 'Company')->first();
        $kindPartnerShip = Kind::where('name', 'Partnership')->first();
        $kindTrust       = Kind::where('name', 'Trust')->first();
        $kindSoleTrader  = Kind::where('name', 'Sole Trader')->first();
        $kindIndividual  = Kind::where('name', 'Individual')->first();

        $application  = Application::find(1);
        $application2 = Application::find(2);
        $application3 = Application::find(3);

        $aLoan = Loan::find(1);
        $bLoan = Loan::find(2);
        $cLoan = Loan::find(3);

        $aBox = Box::find(1);
        $bBox = Box::find(2);
        $cBox = Box::find(3);

        $aPurchase = Purchase::where('description', 'A-Purchase')->first();
        $bPurchase = Purchase::where('description', 'B-Purchase')->first();
        $cPurchase = Purchase::where('description', 'C-Purchase')->first();

        $alf  = Person::where('first_name', 'Alf')->first();
        $brad = Person::where('first_name', 'Brad')->first();
        $carl = Person::where('first_name', 'Carl')->first();
        $doug = Person::where('first_name', 'Doug')->first();

        $aBiz = Business::where('business_legal_name', 'A-Biz')->first();
        $bBiz = Business::where('business_legal_name', 'B-Biz')->first();
        $cBiz = Business::where('business_legal_name', 'C-Biz')->first();
        $dBiz = Business::where('business_legal_name', 'D-Biz')->first();

        $aRef = Reference::find(1);
        $bRef = Reference::find(2);
        $cRef = Reference::find(3);
        $dRef = Reference::find(4);

        $aStreet = Address::where('street_name', 'Apple')->first();
        $bStreet = Address::where('street_name', 'Banana')->first();
        $cStreet = Address::where('street_name', 'Coconut')->first();
        $dStreet = Address::where('street_name', 'Durian')->first();

        $aAsset = Asset::where('asset_description', 'A-Asset')->first();
        $bAsset = Asset::where('asset_description', 'B-Asset')->first();
        $cAsset = Asset::where('asset_description', 'C-Asset')->first();
        $dAsset = Asset::where('asset_description', 'D-Asset')->first();

        $aLiab = Liability::where('description_other', 'A-Liab')->first();
        $bLiab = Liability::where('description_other', 'B-Liab')->first();
        $cLiab = Liability::where('description_other', 'C-Liab')->first();
        $dLiab = Liability::where('description_other', 'D-Liab')->first();

        $aExpense = Expense::where('payment_amount', 1000)->first();
        $bExpense = Expense::where('payment_amount', 2000)->first();
        $cExpense = Expense::where('payment_amount', 3000)->first();
        $dExpense = Expense::where('payment_amount', 4000)->first();

        $aIncome = Income::where('additional_notes', 'A-Income')->first();
        $bIncome = Income::where('additional_notes', 'B-Income')->first();
        $cIncome = Income::where('additional_notes', 'C-Income')->first();
        $dIncome = Income::where('additional_notes', 'D-Income')->first();

        $occ1 = Occupancy::find(1);
        $occ2 = Occupancy::find(2);
        $occ3 = Occupancy::find(3);
		
		
        // relate

        /////////////////////////////////////////////////////////////////////////////////
        // application
        /////////////////////////////////////////////////////////////////////////////////

        // relationship: application->loan  - WORKS

        // $application->loan()->save($aLoan);
        // $bLoan->application()->associate($application);  $bLoan->save();
        // dd($application->loan()->get());
        // dd($bLoan->application()->get());

        // relationship: application->people - WORKS

        // $application->people()->save($alf);
        // $application->people()->save($brad);
        // $application->people()->save($carl);
        // $doug->application()->associate($application);
        // $doug->save();
        //dd($application->people()->get());
        //dd($carl->application()->get());

        // relationship: application->businesses - WORKS

        // $application->businesses()->save($aBiz);
        // $application->businesses()->save($bBiz);
        // $application->businesses()->save($cBiz);
        // $dBiz->application()->associate($application);
        // $dBiz->save();
        //dd($application->businesses()->get());
        //dd($cBiz->application()->get());

        // relationship: application->references - WORKS

        /*
                $application->references()->save($aRef);
                $application->references()->save($bRef);
                $application->references()->save($cRef);
                $dRef->application()->associate($application); $dRef->save();
                dd($application->references()->get());
                dd($cRef->application()->get());
        */

        // relationship: application->addresses

        // $application->addresses()->save($aStreet);
        // $application->addresses()->save($bStreet);
        // $application->addresses()->save($cStreet);
        // $dStreet->application()->associate($application);
        // $dStreet->save();
        // dd($application->addresses()->get());
        // dd($cStreet->application()->get());

        // relationship: application->purchases

        // $application->purchases()->save($aPurchase);
        // $application->purchases()->save($bPurchase);
        // $cPurchase->application()->associate($application); $cPurchase->save();
        // dd($application->purchases()->get());
        // dd($cPurchase->application()->get());

        // relationship: application->box

        // $application->box()->save($aBox);
        // $application2->box()->save($bBox);
        // $cBox->application()->associate($application3); $cBox->save();
        // dd($application->box()->get());
        // dd($cBox->application()->get());

        // relationship: application->assets


		

        // $application->assets()->save($aAsset);
        // $application->assets()->save($bAsset);
        // $cAsset->application()->associate($application); $cAsset->save();
        // dd($application->assets()->get());
        // dd($cAsset->application()->get());

        // relationship: application->liabilities

        // $application->liabilities()->save($aLiab);
        // $application->liabilities()->save($bLiab);
        // $cLiab->application()->associate($application); $cLiab->save();
        // dd($application->liabilities()->get());
        // dd($cLiab->application()->get());

        // relationship: application->incomes

        // $application->incomes()->save($aIncome);
        // $application->incomes()->save($bIncome);
        // $cIncome->application()->associate($application); $cIncome->save();
        // dd($application->incomes()->get());
        // dd($cIncome->application()->get());

        // relationship: application->expenses

        /*
                $application->expenses()->save($aExpense);
                $application->expenses()->save($bExpense);
                $cExpense->application()->associate($application); $cExpense->save();
        */
        // dd($application->expenses()->get());
        // dd($cExpense->application()->get());

        // collection: members

        /*
                $collection = collect([
                    ['product_id' => 'prod-100', 'name' => 'Desk'],
                    ['product_id' => 'prod-200', 'name' => 'Chair'],
                ]);

                dd($collection->pluck('name'));
        */

        //dd($collection->toArray());

        //dd($aLoan->toArray());

        //dd($application->members()->toJson());
        //dd($application->members(["expenses"])->toJson());
        //dd($application->members(["loans", "purchases"]));

        /////////////////////////////////////////////////////////////////////////////////
        // references (with people)
        /////////////////////////////////////////////////////////////////////////////////

        // relationship: people->references - WORKS

        //$alf->references()->save($cRef);
        //$aRef->person()->associate($brad);  $aRef->save();
        //dd($cRef->person()->get());
        //dd($brad->references()->get());

        /////////////////////////////////////////////////////////////////////////////////
        // addresses (and occupancies)
        /////////////////////////////////////////////////////////////////////////////////

        // relationship: people->occupancies - WORKS

        // $alf->occupancies()->save($occ3);
        // $occ1->person()->associate($brad);  $occ1->save();
        // dd($occ1->person()->get());
        // dd($brad->occupancies()->get());

        // relationship: address->occupancies - WORKS

        // $aStreet->occupancies()->save($occ3);
        // $occ1->address()->associate($bStreet);  $occ1->save();
        // dd($occ1->address()->get());
        // dd($bStreet->occupancies()->get());

        // relationship: address->references - WORKS

        //$aStreet->references()->save($cRef);
        //$aRef->address()->associate($bStreet);  $aRef->save();
        //dd($aRef->address()->get());
        //dd($bStreet->references()->get());

        // relationship: business->addresses - WORKS

/*
        $aBiz->addresses()->save($cStreet);
        $bStreet->businesses()->save($dBiz);
        dd($dBiz->addresses()->get());
        dd($cStreet->businesses()->get());
*/

        // relationship: address->assets - WORKS

        //$cStreet->assets()->save($bAsset);
        //$cStreet->assets()->save($cAsset);
        //$aAsset->address()->associate($bStreet);  $aAsset->save();
        //dd($aAsset->address()->get());
        //dd($cStreet->assets()->get());

        // relationship: address->expenses - WORKS

        // $cStreet->expenses()->save($bExpense);
        // $cStreet->expenses()->save($cExpense);
        // $aExpense->address()->associate($bStreet);  $aExpense->save();
        // dd($aExpense->address()->get());
        // dd($cStreet->expenses()->get());

        // relationship: address->incomes - WORKS

        // $cStreet->incomes()->save($bIncome);
        // $cStreet->incomes()->save($cIncome);
        // $aIncome->address()->associate($bStreet);  $aIncome->save();
        // dd($aIncome->address()->get());
        // dd($cStreet->incomes()->get());

        /////////////////////////////////////////////////////////////////////////////////
        // business and FOs
        /////////////////////////////////////////////////////////////////////////////////

        // relationship: business->assets - WORKS

        //$aBiz->assets()->save($aAsset);
        // $aBiz->assets()->save($cAsset);
        // $bAsset->businesses()->save($bBiz);
        // dd($aBiz->assets()->get());
        // dd($bAsset->businesses()->get());

        // relationship: business->liabilities - WORKS

        // $aBiz->liabilities()->save($aLiab);
        // $aBiz->liabilities()->save($cLiab);
        // $bLiab->businesses()->save($bBiz);
        // dd($aBiz->liabilities()->get());
        // dd($bLiab->businesses()->get());

        // $aBiz->liabilities()->detach($aLiab);
        // $aBiz->liabilities()->detach($bLiab);
        // $bBiz->liabilities()->detach($cLiab);

        // relationship: business->incomes - WORKS

        // $aBiz->incomes()->save($aIncome);
        // $aBiz->incomes()->save($cIncome);
        // $bIncome->businesses()->save($bBiz);
        // dd($aBiz->incomes()->get());
        // dd($bIncome->businesses()->get());

        // $aBiz->incomes()->detach($aIncome);
        // $aBiz->incomes()->detach($bIncome);
        // $aBiz->incomes()->detach($cIncome);

        // relationship: business->expenses - WORKS

        // $aBiz->expenses()->save($aExpense);
        // $aBiz->expenses()->save($cExpense);
        // $bExpense->businesses()->save($bBiz);
        // dd($aBiz->expenses()->get());
        // dd($bExpense->businesses()->get());

        // $aBiz->expenses()->detach($aExpense);
        // $aBiz->expenses()->detach($bExpense);
        // $aBiz->expenses()->detach($cExpense);

        /////////////////////////////////////////////////////////////////////////////////
        // person and FOs
        /////////////////////////////////////////////////////////////////////////////////

        // relationship: business->assets - WORKS

        // $alf->assets()->save($aAsset);
        // $alf->assets()->save($cAsset);
        // $bAsset->people()->save($brad);
        // dd($alf->assets()->get());
        // dd($bAsset->people()->get());

        // $alf->assets()->detach($aAsset);
        // $alf->assets()->detach($bAsset);
        // $alf->assets()->detach($cAsset);
        // $brad->assets()->detach($bAsset);

        // relationship: business->liabilities - WORKS

        // $alf->liabilities()->save($aLiab);
        // $alf->liabilities()->save($cLiab);
        // $bLiab->people()->save($brad);
        // dd($alf->liabilities()->get());
        // dd($bLiab->people()->get());

        // $alf->liabilities()->detach($aLiab);
        // $alf->liabilities()->detach($bLiab);
        // $alf->liabilities()->detach($cLiab);
        // $brad->liabilities()->detach($bAsset);

        // relationship: business->incomes - WORKS

        // $alf->incomes()->save($aIncome);
        // $alf->incomes()->save($cIncome);
        // $bIncome->people()->save($brad);
        // dd($alf->incomes()->get());
        // dd($bIncome->people()->get());

        // $alf->incomes()->detach($aIncome);
        // $alf->incomes()->detach($bIncome);
        // $alf->incomes()->detach($cIncome);
        // $brad->incomes()->detach($bAsset);

        // relationship: business->expenses - WORKS

        // $alf->expenses()->save($aExpense);
        // $alf->expenses()->save($cExpense);
        // $bExpense->people()->save($brad);
        // dd($alf->expenses()->get());
        // dd($bExpense->people()->get());

        // $alf->expenses()->detach($aExpense);
        // $alf->expenses()->detach($bExpense);
        // $alf->expenses()->detach($cExpense);
        // $brad->expenses()->detach($bAsset);

        /////////////////////////////////////////////////////////////////////////////////
        // kind relationships - I've disabled these (commented out the relationships in the model classes
        /////////////////////////////////////////////////////////////////////////////////

        // relationship: loan->kind - WORKS - BUT I'VE DISABLED THIS

        // $aLoan->kind()->associate($kindCompany);  $aLoan->save();
        // $kindSoleTrader->loans()->save($bLoan);
        // dd($aLoan->kind()->get());
        // dd($kindSoleTrader->loans()->get());

        // relationship: person->kind - WORKS - BUT I'VE DISABLED THIS

        // $alf->kind()->associate($kindIndividual);  $alf->save();
        // $kindIndividual->people()->save($brad);
        // dd($alf->kind()->get());
        // dd($kindIndividual->people()->get());

        // relationship: business->kind - WORKS - BUT I'VE DISABLED THIS

        // $aBiz->kind()->associate($kindTrust);  $aBiz->save();
        // $kindTrust->businesses()->save($bBiz);
        // dd($aBiz->kind()->get());
        // dd($kindTrust->businesses()->get());

        /////////////////////////////////////////////////////////////////////////////////
        // business structures (loans, businesses, people, references and roles
        /////////////////////////////////////////////////////////////////////////////////

        // new tests (parent as the *able column on businessables, personables, referenceables)

        // relationship: business->people - WORKS

        //$aBiz->people()->save($carl, ['role_id' => 3]); // director role is id 3
        //$brad->parentBusinesses()->save($aBiz, ['role_id' => 3]);
        //$doug->parentBusinesses()->save($cBiz, ['role_id' => 3]);
       
        //dd($aBiz->people()->get());
        //dd($aBiz->people()->get()->first()->pivot->role_id);
        //dd($brad->parentBusinesses()->get());
        //dd($brad->parentBusinesses()->get()->first()->pivot->role_id);

        // relationship: business->businesses - WORKS

        /*
                $aBiz->businesses()->save($bBiz, ['role_id' => 2]); // make bBiz the benefeicial owner role (id 2) or aBiz
                $cBiz->parentBusinesses()->save($bBiz, ['role_id' => 2]); // make cBiz the benefeicial owner role (id 2) or bBiz (inverse approach)
        */
        // dd($aBiz->businesses()->get());
        // dd($aBiz->businesses()->get()->first()->pivot->role_id);
        // dd($cBiz->parentBusinesses()->get());
        //dd($cBiz->parentBusinesses()->get()->first()->pivot->role_id);

        // relationship: loan->people - WORKS

        /*
                $aLoan->people()->save($carl, ['role_id' => 3]); // director role is id 3
                $brad->parentLoans()->save($aLoan, ['role_id' => 3]);
        */
        //dd($aLoan->people()->get());
        //dd($aLoan->people()->get()->first()->pivot->role_id);
        //dd($brad->parentLoans()->get());
        //dd($brad->parentLoans()->get()->first()->pivot->role_id);

        // relationship: loan->businesses - WORKS

        /*
                $aLoan->businesses()->save($cBiz, ['role_id' => 3]); // director role is id 3
                $bBiz->parentLoans()->save($aLoan, ['role_id' => 3]);
        */
        //dd($aLoan->businesses()->get());
        //dd($aLoan->businesses()->get()->first()->pivot->role_id);
        //dd($bBiz->parentLoans()->get());
        //dd($bBiz->parentLoans()->get()->first()->pivot->role_id);

        // relationship: loan->references - WORKS

        /*
                $aLoan->references()->save($cRef, ['role_id' => 3]); // director role is id 3
                $bRef->parentLoans()->save($aLoan, ['role_id' => 3]);
        */
        //dd($aLoan->references()->get());
        //dd($aLoan->references()->get()->first()->pivot->role_id);
        //dd($bRef->parentLoans()->get());
        //dd($bRef->parentLoans()->get()->first()->pivot->role_id);

        /////////////////////////////////////////////////////////////////////////////////
        // FO relationships
        /////////////////////////////////////////////////////////////////////////////////

        // Uncomment and check for errors

        $output = [];

        /* income -> assets */
            // $aIncome->assets()->save($bAsset);
            // $aAsset->incomes()->save($bIncome); // inverse
            // $output['aIncome_assets'] = $aIncome->assets()->get();
            // $output['aAsset_incomes'] = $aAsset->incomes()->get(); // inverse

        /* asset -> liabilities */
            // $aAsset->liabilities()->save($bLiab);
            // $aLiab->assets()->save($bAsset); // inverse
            // $output['aAsset_liabilities'] = $aAsset->liabilities()->get();
            // $output['aLiability_assets'] = $aLiab->assets()->get(); // inverse

        /* asset -> expenses */
            // $aAsset->expenses()->save($bExpense);
            // $aExpense->assets()->save($bAsset); // inverse
            // $output['aAsset_expenses'] = $aAsset->expenses()->get();
            // $output['aExpense_assets'] = $aExpense->assets()->get(); // inverse

        /* liability -> expenses */
            // $aLiab->expenses()->save($bExpense);
            // $aExpense->liabilities()->save($bLiab); // inverse
            // $output['aLiability_expenses'] = $aLiab->expenses()->get();
            // $output['aExpense_liabilities'] = $aExpense->liabilities()->get(); // inverse

        // dd($output);

        // verify relationship in database using queries below

        /* DB QUERIES

            -- income -> assets
            select
                ables.asset_id, a.asset_description,
                ables.assetable_id as 'income_id', i.additional_notes
            from assetables ables
            inner join assets a on
                ables.asset_id = a.id
            inner join incomes i on
                ables.assetable_id = i.id
            where assetable_type = 'incomes';

            -- asset -> liabilities
            select
                ables.asset_id, a.asset_description,
                ables.assetable_id as 'liability_id', l.description_other
            from assetables ables
            inner join assets a on
                ables.asset_id = a.id
            inner join liabilities l on
                ables.assetable_id = l.id
            where assetable_type = 'liabilities';

            -- asset -> expenses
            select
                ables.asset_id, a.asset_description,
                ables.assetable_id as 'expense_id', e.payment_amount
            from assetables ables
            inner join assets a on
                ables.asset_id = a.id
            inner join expenses e on
                ables.assetable_id = e.id
            where assetable_type = 'expenses';

            -- liability -> expenses
            select
                eables.expense_id, e.payment_amount,
                eables.expenseable_id 'liability_id', l.description_other
            from expenseables eables
            inner join expenses e on
                eables.expense_id = e.id
            inner join liabilities l on
                eables.expenseable_id = l.id
            where expenseable_type = 'liabilities';
        */
		
        //$address1 = Address::find(1);
        //dd($address1->occupancies()->get());
        
        //$person1 = Person::find(1);
        //dd($person1->occupancies()->get());
        
        // dd($aIncome->assets()->where('asset_id', $aAsset->id)->get());

        // etc
        
        /////////////////////////////////////////////////////////////////////////////////
        // Flex Status (flow_statuse, step_statuses)
        /////////////////////////////////////////////////////////////////////////////////

        //$ssa = StepStatus::find(1)->first()->application()->first()->guid;
		//dd($ssa);
		
        //$ssf = StepStatus::find(1)->first()->flow()->first()->slug;
		//dd($ssf);
		
		//$fs1 = Flow::find(1)->first()->stepStatuses()->first();
		//dd($fs1);

        /////////////////////////////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////////////////////////////
		
		// validation tests
		
		$aAsset->bsb_number = "123";
		
        //$application->assets()->save($aAsset);
        
		ValidationEngine::validateResource($application, 'assets', $aAsset->id);
		
		dd($aAsset->load('application')->toArray());
		
        /////////////////////////////////////////////////////////////////////////////////
        /////////////////////////////////////////////////////////////////////////////////
		
		
        $application = Application::with(
            [
                'people', 'people.addresses', 'people.incomes', 'people.assets', 'people.liabilities', 'people.expenses',
                'businesses', 'businesses.addresses', 'businesses.incomes', 'businesses.assets', 'businesses.liabilities', 'businesses.expenses',
            ])
            ->where('id', 1)->get();

        dd($application);
    }


    private function createRoles()
    {

        if ( ! Role::find(1)) {

            $role       = new Role();
            $role->name = "Applicant";
            $role->save();

            $role       = new Role();
            $role->name = "Beneficial Owner";
            $role->save();

            $role       = new Role();
            $role->name = "Director";
            $role->save();

            // $role = new Role();
            // $role->name = "Guarantor";
            // $role->save();

            // $role = new Role();
            // $role->name = "Partner";
            // $role->save();

            // $role = new Role();
            // $role->name = "Trustee";
            // $role->save();

        }
    }

    private function createKinds()
    {

        if ( ! Kind::find(1)) {

            $kind       = new Kind();
            $kind->name = "Company";
            $kind->save();

            $kind       = new Kind();
            $kind->name = "Partnership";
            $kind->save();

            $kind       = new Kind();
            $kind->name = "Trust";
            $kind->save();

            $kind       = new Kind();
            $kind->name = "Sole Trader";
            $kind->save();

            $kind       = new Kind();
            $kind->name = "Individual";
            $kind->save();

        }
    }

    /***********************************************************
     * primary objects
     *
     */

    private function createApplications()
    {

        // Application

        if ( ! Application::find(1)) {
            $application = new Application();
            $application->save();
        }
        if ( ! Application::find(2)) {
            $application = new Application();
            $application->save();
        }
        if ( ! Application::find(3)) {
            $application = new Application();
            $application->save();
        }
    }

    private function createLoans()
    {

        if ( ! Loan::find(1)) {
            $loan                   = new Loan();
            $loan->lead_loan_amount = 33; // just setting a field to help identify the record in the db (change it to whatever for testing)
            $loan->save();

        }
        if ( ! Loan::find(2)) {
            $loan                   = new Loan();
            $loan->lead_loan_amount = 66; // just setting a field to help identify the record in the db (change it to whatever for testing)
            $loan->save();

        }
        if ( ! Loan::find(3)) {
            $loan                   = new Loan();
            $loan->lead_loan_amount = 99; // just setting a field to help identify the record in the db (change it to whatever for testing)
            $loan->save();

        }
    }

    private function createPeople()
    {

        if ( ! Person::where('first_name', 'Alf')->count()) {

            $person             = new Person();
            $person->first_name = "Alf";
            $person->save();
        }
        if ( ! Person::where('first_name', 'Brad')->count()) {

            $person             = new Person();
            $person->first_name = "Brad";
            $person->save();
        }
        if ( ! Person::where('first_name', 'Carl')->count()) {

            $person             = new Person();
            $person->first_name = "Carl";
            $person->save();
        }
        if ( ! Person::where('first_name', 'Doug')->count()) {

            $person             = new Person();
            $person->first_name = "Doug";
            $person->save();
        }

    }

    private function createBusinesses()
    {

        if ( ! Business::where('business_legal_name', 'A-Biz')->count()) {

            $business                      = new Business();
            $business->business_legal_name = "A-Biz";
            $business->save();
        }
        if ( ! Business::where('business_legal_name', 'B-Biz')->count()) {

            $business                      = new Business();
            $business->business_legal_name = "B-Biz";
            $business->save();
        }
        if ( ! Business::where('business_legal_name', 'C-Biz')->count()) {

            $business                      = new Business();
            $business->business_legal_name = "C-Biz";
            $business->save();
        }
        if ( ! Business::where('business_legal_name', 'D-Biz')->count()) {

            $business                      = new Business();
            $business->business_legal_name = "D-Biz";
            $business->save();
        }
    }

    private function createReferences()
    {

        if ( ! Reference::find(1)) {
            $ref = new Reference();
            $ref->save();
        }
        if ( ! Reference::find(2)) {
            $ref = new Reference();
            $ref->save();
        }
        if ( ! Reference::find(3)) {
            $ref = new Reference();
            $ref->save();
        }
        if ( ! Reference::find(4)) {
            $ref = new Reference();
            $ref->save();
        }
    }

    /***********************************************************
     * secondary objects
     *
     */

    private function createAddresses()
    {

        if ( ! Address::where('street_name', 'Apple')->count()) {

            $address                = new Address();
            $address->street_number = 1;
            $address->street_name   = "Apple";
            $address->street_type   = "Street";
            $address->save();
        }

        if ( ! Address::where('street_name', 'Banana')->count()) {

            $address                = new Address();
            $address->street_number = 2;
            $address->street_name   = "Banana";
            $address->street_type   = "Street";
            $address->save();
        }

        if ( ! Address::where('street_name', 'Coconut')->count()) {

            $address                = new Address();
            $address->street_number = 3;
            $address->street_name   = "Coconut";
            $address->street_type   = "Street";
            $address->save();
        }
        if ( ! Address::where('street_name', 'Durian')->count()) {

            $address                = new Address();
            $address->street_number = 4;
            $address->street_name   = "Durian";
            $address->street_type   = "Street";
            $address->save();
        }
    }

    private function createOccupancies()
    {

        if ( ! Occupancy::find(1)) {
            $loan = new Occupancy();
            $loan->save();
        }
        if ( ! Occupancy::find(2)) {
            $loan = new Occupancy();
            $loan->save();
        }
        if ( ! Occupancy::find(3)) {
            $loan = new Occupancy();
            $loan->save();
        }
    }

    private function createPurchases()
    {

        if ( ! Purchase::where('description', 'A-Purchase')->count()) {

            $purchase              = new Purchase();
            $purchase->description = "A-Purchase";
            $purchase->save();
        }
        if ( ! Purchase::where('description', 'B-Purchase')->count()) {

            $purchase              = new Purchase();
            $purchase->description = "B-Purchase";
            $purchase->save();
        }
        if ( ! Purchase::where('description', 'C-Purchase')->count()) {

            $purchase              = new Purchase();
            $purchase->description = "C-Purchase";
            $purchase->save();
        }
    }

    private function createBoxes()
    {

        if ( ! Box::find(1)) {
            $box = new Box();
            $box->save();
        }
        if ( ! Box::find(2)) {
            $box = new Box();
            $box->save();
        }
        if ( ! Box::find(3)) {
            $box = new Box();
            $box->save();
        }
    }

    /***********************************************************
     * financial objects
     *
     */

    private function createAssets()
    {

        if ( ! Asset::where('asset_description', 'A-Asset')->count()) {

            $asset                    = new Asset();
            $asset->asset_description = "A-Asset";
            $asset->save();
        }
        if ( ! Asset::where('asset_description', 'B-Asset')->count()) {

            $asset                    = new Asset();
            $asset->asset_description = "B-Asset";
            $asset->save();
        }
        if ( ! Asset::where('asset_description', 'C-Asset')->count()) {

            $asset                    = new Asset();
            $asset->asset_description = "C-Asset";
            $asset->save();
        }
        if ( ! Asset::where('asset_description', 'D-Asset')->count()) {

            $asset                    = new Asset();
            $asset->asset_description = "D-Asset";
            $asset->save();
        }

    }

    private function createLiabilities()
    {

        if ( ! Liability::where('description_other', 'A-Liab')->count()) {

            $asset                    = new Liability();
            $asset->description_other = "A-Liab";
            $asset->save();
        }
        if ( ! Liability::where('description_other', 'B-Liab')->count()) {

            $asset                    = new Liability();
            $asset->description_other = "B-Liab";
            $asset->save();
        }
        if ( ! Liability::where('description_other', 'C-Liab')->count()) {

            $asset                    = new Liability();
            $asset->description_other = "C-Liab";
            $asset->save();
        }
        if ( ! Liability::where('description_other', 'D-Liab')->count()) {

            $asset                    = new Liability();
            $asset->description_other = "D-Liab";
            $asset->save();
        }
    }

    private function createIncomes()
    {

        if ( ! Income::where('additional_notes', 'A-Income')->count()) {

            $income                   = new Income();
            $income->additional_notes = "A-Income";
            $income->save();
        }
        if ( ! Income::where('additional_notes', 'B-Income')->count()) {

            $income                   = new Income();
            $income->additional_notes = "B-Income";
            $income->save();
        }
        if ( ! Income::where('additional_notes', 'C-Income')->count()) {

            $income                   = new Income();
            $income->additional_notes = "C-Income";
            $income->save();
        }
        if ( ! Income::where('additional_notes', 'D-Income')->count()) {

            $income                   = new Income();
            $income->additional_notes = "D-Income";
            $income->save();
        }
    }

    private function createExpenses()
    {

        if ( ! Expense::where('payment_amount', 1000)->count()) {

            $expense                 = new Expense();
            $expense->payment_amount = 1000;
            $expense->save();
        }
        if ( ! Expense::where('payment_amount', 2000)->count()) {

            $expense                 = new Expense();
            $expense->payment_amount = 2000;
            $expense->save();
        }
        if ( ! Expense::where('payment_amount', 3000)->count()) {

            $expense                 = new Expense();
            $expense->payment_amount = 3000;
            $expense->save();
        }
        if ( ! Expense::where('payment_amount', 4000)->count()) {

            $expense                 = new Expense();
            $expense->payment_amount = 4000;
            $expense->save();
        }
    }

}
