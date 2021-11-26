<?php

namespace App\JsonApi\V1\Commitments;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\Commitment;
use Illuminate\Support\Collection;
use App\User;

class Schema extends BaseSchema
{
    protected $resourceType = 'commitments';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {   
        
        // dd(Commitment::find($resource->id)->committeds()->get(['commitmentable_type','commitmentable_id']))->toArray();
        
        return $this->formatRelationships($resource, [
            'application' => array(),
            'terms'       => array(),
            'committer'   => array(),
            'committeds'   => [
                self::DATA => function () use ($resource) {
                    
                    if(Commitment::find($resource->id)->committeds){
                        
                        $committeds = $resource->committeds()->get();
                        $collectionModel = array();
                        
                        foreach ($committeds as $commitment) {
                            
                            $relationship = $commitment->pivot->commitmentable_type;
                            $relData = $commitment->{$relationship}()->first();
                            
                            array_push($collectionModel,$relData);
                            
                        }
                        
                        return new Collection($collectionModel);
                    } 
                    
                    return null;
                    
                },
            ],
        ]);
    }
}
