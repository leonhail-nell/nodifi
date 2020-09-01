<?php

namespace Tests\Unit\FAM;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;

class ValidationTest extends TenancyTestCase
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
    protected $seeders = ['FlexSeeder', 'TestLocalFieldFlowSeeder'];

    private $debug = false;

    public function testStart()
    {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testFieldValidationRuleRelationship()
    {
        $parentData = [ 'fields', 'hasMany', 'validationRules'];
        $childData = [ 'validation-rules', 'belongsTo', 'field'];

        $this->relationshipChecker($parentData, $childData);
    }


    public function testFieldValidationRelationship()
    {
        $parentData = [ 'fields', 'hasMany', 'validations'];
        $childData = [ 'validations', 'belongsTo', 'field'];

        $this->relationshipChecker($parentData, $childData);
    }

    public function testFieldFlowRelationship()
    {
        $parentData = [ 'fields', 'belongsToMany', 'flows'];
        $childData = [ 'flows', 'belongsToMany', 'fields'];

        $this->relationshipChecker($parentData, $childData);
    }

    public function testValidationRuleFlowRelationship()
    {
        $parentData = [ 'validation-rules', 'belongsToMany', 'flows'];
        $childData = [ 'flows', 'belongsToMany', 'validationRules'];

        $this->relationshipChecker($parentData, $childData);
    }

    //************************************************************

    public function testEnd() {
        $this->end();
    }

    private function relationshipChecker($parentData, $childData)
    {
        list($parent, $parentRelationshipType, $relationshipToChild) = $parentData;
        list($child, $childRelationshipType, $relationshipToParent) = $childData;

        $parents = FactoryHelpers::makeResource($parent, 2);
        $children = FactoryHelpers::makeResource($child, 2);

        // relationship
        $parents[0]->$relationshipToChild()->save($children[0]);

        // regular approach
        // $parentsChild = $parents[0]->$relationshipToChild()->first();
        // $relationshipTest = $parentsChild->id == $children[0]->id;

        // alternative approach
        $parentClass = Resources::getClass($parent);
        $parentData = $parentClass::with($relationshipToChild)->find($parents[0]->id);
        $parentsChild = $parentData->$relationshipToChild->first();

        $relationshipTest = $parentsChild->id == $children[0]->id;

        // -----------------------------------------------------------------------------

        // inverse-relationship
        if ($childRelationshipType == 'belongsToMany') {
            $children[1]->$relationshipToParent()->save($parents[1]);
        } else {
            $children[1]->$relationshipToParent()->associate($parents[1])->save();
        }

        // regular approach
        // $childsParent = $children[1]->$relationshipToParent()->first();
        // $inverseRelationshipTest = $childsParent->id == $parents[1]->id;

        // alternative approach
        $childClass = Resources::getClass($child);
        $childData = $childClass::with($relationshipToParent)->find($children[1]->id);
        $childsParent = $childData->$relationshipToParent()->first();

        $inverseRelationshipTest = $childsParent->id == $parents[1]->id;

        // -----------------------------------------------------------------------------

        $assertion = $relationshipTest && $inverseRelationshipTest;

        // -----------------------------------------------------------------------------

        $output = [
            'relationship' => [
                $parent => $parentData->toArray()
            ],
            'inverse-relationship' => [
                $child => $childData->toArray()
            ]
        ];

        Console::assertion("$parent - $child relationship", $assertion, $this->debug);
        Console::log(json_encode($output, JSON_PRETTY_PRINT), $this->debug);

        $this->assertTrue($assertion);
    }
}