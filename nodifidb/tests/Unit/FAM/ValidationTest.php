<?php

namespace Tests\Unit\FAM;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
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

    const kindId_RequiredByKinds = 14;
    const kindId_IfThenElseCondition = 3;
    const field = 'being_sold_traded';
    const validate = 'being_sold_traded_required';

    protected $resource;
    protected $sortFields;

    public function testStart()
    {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testFieldValidationRuleRelationship()
    {
        $parentData = [
            'fields',
            ['validationRules', 'save'],
            'name'
        ];

        $childData = [
            'validation-rules',
            ['field', 'associate'],
            'name'
        ];

        $this->relationshipChecker($parentData, $childData);
    }


    public function testFieldValidationRelationship()
    {
        $parentData = [
            'fields',
            ['validations', 'save'],
            'name'
        ];

        $childData = [
            'validations',
            ['field', 'associate'],
            'message'
        ];

        $this->relationshipChecker($parentData, $childData);
    }

    public function testFieldFlowRelationship()
    {
        $parentData = [
            'fields',
            ['flows', 'save'],
            'name'
        ];

        $childData = [
            'flows',
            ['fields', 'save'],
            'slug'
        ];

        $this->relationshipChecker($parentData, $childData);
    }

    public function testValidationRuleFlowRelationship()
    {
        $parentData = [
            'validation-rules',
            ['flows', 'save'],
            'name'
        ];

        $childData = [
            'flows',
            ['validationRules', 'save'],
            'slug'
        ];

        $this->relationshipChecker($parentData, $childData);
    }

    //************************************************************

    public function testEnd() {
        $this->end();
    }

    private function relationshipChecker($parentData, $childData)
    {
        list($parent, $childRelationship, $parentField) = $parentData;
        list($child, $parentRelationship, $childField) = $childData;

        list($childRelationshipName, $chilFn) = $childRelationship;
        list($parentRelationshipName, $parentFn) = $parentRelationship;

        $parents = FactoryHelpers::makeResource($parent, 2);
        $children = FactoryHelpers::makeResource($child, 2);

        // relationship
        $parents[0]->$childRelationshipName()->$chilFn($children[0]);
        $parentsChild = $parents[0]->$childRelationshipName()->first();
        $relationshipTest = $parentsChild->id == $children[0]->id;

        // inverse-relationship
        $children[1]->$parentRelationshipName()->$parentFn($parents[1]);
        if ($parentFn == 'associate') {
            $children[1]->save();
        }

        $childsParent = $children[1]->$parentRelationshipName()->first();
        $inverseRelationshipTest = $childsParent->id == $parents[1]->id;

        $assertion = $relationshipTest && $inverseRelationshipTest;

        $output = [
            'relationship' => [
                $parent => [
                    'id' => $parents[0]->id,
                    $parentField => $parents[0]->$parentField,
                    $child => [
                        'id' => $parentsChild->id,
                        $childField => $parentsChild->$childField,
                    ]
                ]
            ],
            'inverse-relationship' => [
                $child => [
                    'id' => $children[1]->id,
                    $childField => $children[1]->$childField,
                    $parent => [
                        'id' => $childsParent->id,
                        $parentField => $childsParent->$parentField,
                    ]
                ]
            ]
        ];

        Console::assertion("$parent - $child relationship", $assertion, $this->debug);
        Console::log(json_encode($output, JSON_PRETTY_PRINT), $this->debug);

        $this->assertTrue($assertion);
    }
}