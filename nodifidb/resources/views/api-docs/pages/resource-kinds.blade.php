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
			<p>Kinds are references and classifies the type of FAM resource which they belong to.
			<br />

			e.g. There are different "kinds" for the loans resource (Individual, Company, Partnership, etc.)</p>

		    @include('api-docs.resources.kinds.blade.structure', ['kinds' => $data['kinds']])

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>