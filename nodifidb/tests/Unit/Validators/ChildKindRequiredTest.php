<?php

namespace Tests\Unit\Validators;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Kind;
use App\Nodifi\ValidationEngine\Validators\ChildKindRequiredValidator;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ChildKindRequiredTest extends TenantedTestCase
{
    private $validator = ChildKindRequiredValidator::class;

    private $kindIds = [];

    /** @test */
    public function it_validates_child_kinds_required()
    {
        $validator = new $this->validator;

        $kind = Kind::find('10-17');
        $record = FactoryHelpers::factory('assets')->make();
        $record->kind()->associate($kind)->save();

        $kind_id = $record->kind_id;

        $this->getKindsHierarchy($kind);

        foreach ($this->kindIds as $id) {
            $recordKind = Kind::find($id);

            $kind_id = ($kind_id == $id) ? $kind_id : null;

            $this->makeOutput($record, $recordKind, $kind_id);

            $expectedResult = $recordKind->children()->get()->isEmpty();
            $expectedMessage = $this->getExpectedMessage('assets', $expectedResult, $recordKind);

            $record->kind()->associate($recordKind)->save();

            $this->assertSame($expectedResult, $validator->validate($record, null));
            $this->assertSame($expectedMessage, $validator->message());
        }
    }

    private function makeOutput($record, $kind, $kind_id = null)
    {
        $children_ids = $kind->children()->pluck('id');

        if ($kind_id != null) {
            return [
                $record->type => [
                    'id' => $record->id,
                    'kind_id' => $record->kind_id,
                    'kind' => [
                        'id' => $kind->id,
                        'name' => $kind->name,
                        'children_ids' => $children_ids,
                    ],
                ],
            ];
        }

        return [
            $record->type => [
                'id' => $record->id,
                'kind' => [
                    'id' => $kind->id,
                    'name' => $kind->name,
                    'children_ids' => $children_ids,
                ],
            ],
        ];
    }

    private function getKindsHierarchy($parent)
    {
        $ctr = 0;
        $kindData['kinds'] = [
            'id' => $parent->id,
            'name' => $parent->name,
            'children' => [],
        ];

        $children = $parent->children()->get();
        array_push($this->kindIds, $parent->id);

        foreach ($children as $child) {
            if ($child->children()->get()->isNotEmpty()) {
                $childData = [
                    'id' => $child->id,
                    'name' => $child->name,
                    'children' => [],
                ];
                $data = $this->getChildrenHierarchy($child, $childData);
                array_push($this->kindIds, $child->id);
            } else {
                $data = [
                    'id' => $child->id,
                    'name' => $child->name,
                    'children' => [],
                ];
                if ($ctr != 1) {
                    array_push($this->kindIds, $child->id);
                    $ctr = 1;
                }
            }
            array_push($kindData['kinds']['children'], $data);
        }

        sort($this->kindIds);

        return $kindData;
    }

    private function getChildrenHierarchy($parent, $childrenData = [])
    {
        $ctr = 0;
        $children = $parent->children()->get();

        foreach ($children as $child) {
            if ($child->children()->get()->isNotEmpty()) {
                $childData = [
                    'id' => $child->id,
                    'name' => $child->name,
                    'children' => [],
                ];
                $data = $this->getChildrenHierarchy($child, $childData);
                array_push($this->kindIds, $child->id);
            } else {
                $data = [
                    'id' => $child->id,
                    'name' => $child->name,
                    'children' => [],
                ];
                if ($ctr != 1) {
                    array_push($this->kindIds, $child->id);
                    $ctr = 1;
                }
            }
            array_push($childrenData['children'], $data);
        }

        return $childrenData;
    }

    private function getExpectedMessage($resource, $expectedResult, $kind)
    {
        $limit = 255; // this is the database field limit for validations.message. Please see App\Nodifi\ValidationEngine\Validators\Validator.php

        if (! $expectedResult) {
            $children = $kind->children()->pluck('name');

            return DataHelpers::maxString($limit, ucfirst($resource)." of kind '".$kind->name."' require a sub-selection of 1 of these kinds: '".$children->implode("','")."'");
        }

        return 'Validation passed.';
    }
}
