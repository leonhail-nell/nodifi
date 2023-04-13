@php
	if($data['resource']['plural'] == 'kinds') {
		$kinds = getKinds();
		$data['kinds'] = buildTree($kinds, []);
	}

	function getKinds()
	{
		return \App\Models\Application\Kind::orderByRaw('CONVERT(id, UNSIGNED) asc')->get()->toArray();
	}

	function buildTree(array $elements, array $branch, $parentKindId=null)
	{
        // group elements by parents if it does not comes on the parameters
        if (empty($branch)) {
            $branch = array();

            foreach ($elements as $element) {
                $branch[$element["parent_kind_id"]][$element["id"]] = $element;
            }
        }

		$mark_up = '';

        // echo the childs referenced by the parentId parameter
        if (isset($branch[$parentKindId])) {
            $mark_up .= "<ul>";

            foreach ($branch[$parentKindId] as $keyBranch => $itemBranch) {
				if(!isset($itemBranch['parent_kind_id'])) {
					$mark_up .= "<strong>".$itemBranch['name']." Kinds</strong>";
					$mark_up .= "<li><span class='kind-id-label'>id: </span><span class='kind-id-value'>".$itemBranch['id']."</span> | <span class='kind-name-label'>name: </span><span class='kind-name-value'>".$itemBranch['name']."</span>";
				} else {
					$mark_up .= "<li><span class='kind-id-label'>id: </span><span class='kind-id-value'>".$itemBranch['id']."</span> | <span class='kind-name-label'>name: </span><span class='kind-name-value'>".$itemBranch['name']."</span>";
				}
                $mark_up .= buildTree($elements, $branch, $itemBranch["id"]); // iterate with the actual Id to check if this record have childs
                $mark_up .= "</li>";
            }

            $mark_up .= "</ul>";
        }

		return $mark_up;
    }
@endphp

<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Read operations for the {{ $data['resource']['plural'] }} resource. Kinds are references and classify the type of <a href="help-glossary#fam">FAM</a> resource which they belong to e.g. There are different "kinds" for the loans resource (Individual, Company, Partnership, etc.)
			<br><br>
			The kinds resource also contains self-referencing hierarchical data. The hierarchies can be resolved by following the <code>parent</code> and <code>children</code> relationships for each kind e.g. the hierarchy for the "Camper Trailer" kind can be resolved as "Purchase" (kind id 9-1) > "Leisure Goods" (kind id 9-3) > "Camper Trailer" (kind id 9-6). See the "Structure" section below where all kinds have been resolved into hierarchical representation.
			</p>
			

		    @include('api-docs.resources.kinds.blade.structure', ['kinds' => $data['kinds']])

			@include('api-docs.bits.resource', ['data' => $data])
			
		</div>

	</div>

</div>
