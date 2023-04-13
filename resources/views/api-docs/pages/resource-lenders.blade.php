<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Read operations for the <code>{{ $data['resource']['plural'] }}</code> resource. Lenders resource is a reference FAM resource.</p>
			
			<p style="margin-bottom: 20px;"><strong>NOTE :</strong> Its record is system generated. All active lenders in the platform are in the below table.</p>
			

		    @include('api-docs.resources.lenders.blade.structure', ['data' => $data])

			@include('api-docs.bits.resource', ['data' => $data])
			
		</div>

	</div>

</div>
