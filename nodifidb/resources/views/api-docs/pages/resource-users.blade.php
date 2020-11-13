
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Read operations for the {{ $data['resource']['plural'] }} resource.</p>
			
			<h4 id="resource-headers" class="pb-5">Headers</h4>
			
			@include('api-docs.bits.resource-headers-authenticated', ['data' => $data])
			
			@include('api-docs.bits.resource-requests', ['data' => $data])
			 
			@include('api-docs.bits.resource-relationships', ['data' => $data])
			
			@include('api-docs.bits.resource-examples', ['data' => $data])

		</div>

	</div>

</div>