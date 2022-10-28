
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p style="margin-bottom: 20px;">Create and read operations for the {{ $data['resource']['plural'] }} resource. Once created, they cannot be updated or deleted.</p>

			<p style="margin-bottom: 20px;">The commitments resource is where the authenticated user and the related application data are stored. The authenticated user will be the default value for the committer entity.</p>

			<p>When creating commitments records, the attributes sent in the payload should not be filled as they will be filled in the relationship data (See post request example).</p>

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>
