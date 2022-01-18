
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p style="margin-bottom: 20px;">Read operations for the {{ $data['resource']['plural'] }} resource.</p>

			<p style="margin-bottom: 20px;">The term-groups resource is where the group of terms and conditions per lender data are stored.</p>

			<p style="margin-bottom: 20px;"><strong>NOTE :</strong> Term groups that are seeded (source is equal to seed) cannot be updated/deleted.</p>

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>
