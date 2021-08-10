
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Kinds are references and classifies the type of FAM resource which they belong to.
			<br />

			e.g. There are different "kinds" for the loans resource (Individual, Company, Partnership, etc.)</p>

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>