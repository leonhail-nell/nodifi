<?php

namespace Tests\Unit\Validators;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Http\Helpers\DataHelpers;

use App\Models\Application\Kind;

class ChildKindRequiredTest extends TenancyTestCase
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
    protected $seeders = ['KindsTableSeeder'];
    
    private $validatorPath = '\\App\\Nodifi\\ValidationEngine\\Validators\\';
    private $validatorName = 'ChildKindRequired';
    private $validatableKindId = "10-17";
    private $kindIds = [];
    
    // This runs every for testFunction
    public function setUp(): void {
        parent::setUp();
    }

    // Add any one time initializations here
    protected function init() {}

    public function testStart() {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testValidator()
    {
        $resource = 'assets';
        $expectedResult = true;
        $validator = $this->getValidatorClass();
        
        // $kindNew = FactoryHelpers::makeResource('kinds');
        // $kindNew->parent_kind_id = 28;
        // $kindNew->save();
        
        $kind = Kind::find($this->validatableKindId);
        $record = FactoryHelpers::makeResource($resource);
        $record->kind()->associate($kind)->save();
        $kind_id = $record->kind_id;
        
        $childrenKinds = $kind->children()->get();
        
        $kinds = $this->getKindsHierarchy($kind,$resource);
        sort($this->kindIds);
        
        Console::logTitle($this->validatorName);
        Console::logScenario("Kinds");
        Console::log(json_encode($kinds, JSON_PRETTY_PRINT),false);
        
        foreach ($this->kindIds as $id) {
            
            $recordKind = Kind::find($id);
            
            $kind_id = ($kind_id == $id) ? $kind_id : null;
            
            $output = $this->makeOutput($record,$recordKind,$kind_id);
            
            $expectedResult = !$this->hasChildren($recordKind->children()->get());
            $expectedMessage = $this->getExpectedMessage($resource,$expectedResult,$recordKind);
            
            $record->kind()->associate($recordKind)->save();
            
            $result = $validator->validate($record,null);
            $resultMessage = $validator->message();
            
            Console::logScenario("Test $id - $resource with kind '$recordKind->name'");
            Console::log(json_encode($output, JSON_PRETTY_PRINT), false);
            
            Console::logValidationsPassedResult($result, $expectedResult); // validations.passed
            $passedAssertion = ($expectedResult == $result);
            
            Console::logValidationsMessageResult($resultMessage, $expectedMessage); // validations.message
            $messageAssertion = ($resultMessage === $expectedMessage);
            
            $this->assertEquals($passedAssertion, $messageAssertion);
            
        }
        
        
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }
    
    private function getValidatorClass()
    {
        if (is_null($this->validatorName)) {
            dd('Please set $validatorName in your test!');
        }

        $class = $this->validatorPath . $this->validatorName . 'Validator';

        return new $class();
    }
    
    private function makeOutput($record,$kind,$kind_id=null)
    {    
        $children_ids = $this->getChildrenIds($kind);
        
        if($kind_id!=null){
            return [
                $record->type => [
                    "id" => $record->id,
                    "kind_id" => $record->kind_id,
                    "kind" => [
                        "id" => $kind->id,
                        "name" => $kind->name,
                        "children_ids" => $children_ids
                    ]
                ]
            ];
        } else {
            return [
                $record->type => [
                    "id" => $record->id,
                    "kind" => [
                        "id" => $kind->id,
                        "name" => $kind->name,
                        "children_ids" => $children_ids
                    ]
                ]
            ];
        }
        
        
    }
    
    
    private function getKindsHierarchy($parent)
    {   
        $ctr=0;
        $kindData["kinds"] = [
            "id" => $parent->id,
            "name" => $parent->name,
            "children" => []
        ];
        
        $children = $parent->children()->get();
        array_push($this->kindIds,$parent->id);
        
        foreach ($children as $child) {
            if( $this->hasChildren($child->children()->get()) ){
                $childData = [
                    "id" => $child->id,
                    "name" => $child->name,
                    "children" => []
                ];
                $data = $this->getChildrenHierarchy($child,$childData);
                array_push($this->kindIds,$child->id);
            } else {
                $data = [
                    "id" => $child->id,
                    "name" => $child->name,
                    "children" => []
                ];
                if($ctr!=1){
                    array_push($this->kindIds,$child->id);
                    $ctr=1; 
                }
            }
            array_push($kindData["kinds"]["children"],$data);
        }
        
        return $kindData;
    }
    
    private function getChildrenHierarchy($parent,$childrenData=array())
    {   
        $ctr=0;
        $children = $parent->children()->get();
        
        foreach ($children as $child) {
            if( $this->hasChildren($child->children()->get()) ){
                $childData = [
                    "id" => $child->id,
                    "name" => $child->name,
                    "children" => []
                ];
                $data = $this->getChildrenHierarchy($child,$childData);
                array_push($this->kindIds,$child->id);
            } else {
                $data = [
                    "id" => $child->id,
                    "name" => $child->name,
                    "children" => []
                ];
                if($ctr!=1){
                    array_push($this->kindIds,$child->id);
                    $ctr=1; 
                }
            }
            array_push($childrenData['children'],$data);
        }
        
        return $childrenData;
    }
    
    private function getExpectedMessage($resource,$expectedResult,$kind){

        $limit = 255; // this is the database field limit for validations.message. Please see App\Nodifi\ValidationEngine\Validators\Validator.php
        if(!$expectedResult){
            $children = $kind->children()->pluck('name');
            $message = DataHelpers::maxString($limit, ucfirst($resource)." of kind '".$kind->name."' require a sub-selection of 1 of these kinds: '".$children->implode("','")."'");
        } else {
            $message = "Validation passed.";
        }
        
        return $message;

    }
    
    private function getChildrenIds($parent)
    {
        $childrenIds = $parent->children()->pluck('id');
        if(!empty($childrenIds))
            return $childrenIds;
            
        return [];
    }
    
    private function hasChildren($children)
    {   
        if($children->isNotEmpty())
            return true;
        
        return false;
    }
}