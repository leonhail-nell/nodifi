
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p style="margin-bottom: 20px;">Read operations for the {{ $data['resource']['plural'] }} resource.</p>

			<p style="margin-bottom: 20px;">The terms resource is where the terms and conditions data are stored.</p>

			<p style="margin-bottom: 20px;"><strong>NOTE :</strong> Terms cannot be updated/deleted.</p>

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>
