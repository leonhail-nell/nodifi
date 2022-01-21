
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p style="margin-bottom: 20px;">Read operations for the {{ $data['resource']['plural'] }} resource.</p>

			<p style="margin-bottom: 20px;">The term-groups resource is where the group of terms and conditions per lender data are stored.</p>

			<div class="alert alert-primary" role="alert">
				<h4>Term Group Source: Seed vs API</h4>
				<p style="margin-bottom: 0;">Term groups that are seeded (<code>term-group.source == 'seed'</code>) cannot be updated/deleted via the API. This is to ensure a single source of truth for any 1 <code>term-groups</code> record.</p>
			</div>

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>
