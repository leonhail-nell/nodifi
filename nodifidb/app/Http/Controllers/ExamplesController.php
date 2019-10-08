<?php

namespace App\Http\Controllers;

use App\Tenant;
use Illuminate\Http\Request;
use App\Application;
use App\Loan;
use App\Person;
use App\Business;
use App\Address;
use App\Income;

class ExamplesController extends Controller
{
    /**
     * Basic examples for showing relationships
     *
     * @return Response
     */
    public function index()
    {

        /***********************************************************
         * Get an application and all people/businesses
         * This examples gets all people/businesses attached, plus their attached addresses and financial info
         * If you always need all of this info, you could define it in the model to always include it with:
         * protected $appends = ['addresses']
         *
         */

          $application = Application::with(
            [
              'people', 'people.addresses', 'people.incomes', 'people.assets', 'people.liabilities', 'people.expenses',
              'businesses', 'businesses.addresses', 'businesses.incomes', 'businesses.assets', 'businesses.liabilities', 'businesses.expenses',
            ])
            ->where('id', 1)->get();
          
          dd($application);
        
        /***********************************************************
         * Finding basic entities for manipulation
         *
         */

          $person = Person::find(1);
          $business = Business::find(1);
        
        /***********************************************************
         * Address Relationship
         * These examples all work with the other financial objects below in the same way
         *
         */
         
        // Attach address including the extra pvid field
        
          $person->addresses()->attach(1, ['residential_situation_pvid' => 12]);
        
        // Other methods of dealing with relationships
        // Populate new address, save and attach in one call
        
          $address = new Address;
          $address->street_number = 50;
        
          $person->addresses()->save($address, ['residential_situation_pvid' => 12]);
          
        // If already dealing with a bunch of addresses, 'sync' them all
        // This also deletes any addresses not included within the passed list
        
          $person->addresses()->sync([1 => ['residential_situation_pvid' => 12], 2, 3]);
        
        // Get the first person, return all relationships hyrdated
        
          $example = Person::with(['addresses', 'incomes', 'assets', 'liabilities', 'expenses'])->first();
          dump($example);
          
          
        /***********************************************************
         * People Relationships
         *
         */
        
        // Attaching an income to a person
        
          $person->incomes()->attach(1);
        
        // Attaching an asset to a person
        
          $person->assets()->attach(1);
          
        // Attaching an income to a person
        
          $person->liabilities()->attach(1);
        
        // Attaching an expense
        
          $person->expenses()->attach(1);
          
          
        /***********************************************************
         * Business Relationships
         *
         */
          
        // Attaching an income to a business
        
          $business->incomes()->attach(1);
        
        // Attaching an asset to a person
        
          $business->assets()->attach(1);
          
        // Attaching an income to a person
        
          $business->liabilities()->attach(1);
        
        // Attaching an expense
        
          $business->expenses()->attach(1);
          
          
        /***********************************************************
         * Dealing with the Loan / Business / Person / Role relationship
         *
         */
         
        // Attaching a business to a loan, including the role ID
         
          $loan = Loan::find(1);
          $business = Business::find(1);
        
          $loan->businesses()->attach($business, ['role_id' => 1]);

        // Attaching a business to a another business, including the role ID

          $parent_business = Business::find(1);
          $child_business = Business::find(2);
  
          $child_business->businesses()->attach($parent_business, ['role_id' => 1]);
        
        //Attaching a business to a person, including the role ID
         
          $business = Business::find(1);
          $person = Person::find(1);
  
          $person->businesses()->attach($business, ['role_id' => 1]);

    }
    
}
