
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p style="margin-bottom: 20px;">Read operations for the {{ $data['resource']['plural'] }} resource.</p>

			<p style="margin-bottom: 20px;"><strong>NOTE :</strong> Everyone can read the resource but only Admin has the permission to create, update and delete a record</p>

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>
