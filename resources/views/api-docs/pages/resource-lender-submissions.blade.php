
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucwords(str_replace("-"," ",$data['resource']['plural'])) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>CRUD operations for the {{ $data['resource']['plural'] }} resource.</p>

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>