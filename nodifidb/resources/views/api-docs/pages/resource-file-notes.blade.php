
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>CRUD operations for the {{ $data['resource']['plural'] }} resource. For this to work, one needs to complete an application.</p>

			<p>When creating or updating this resource, you only need pass a value for the <code>sf-comment-body</code> (See POST example). Other fields shouldn't be populated as this will be filled by a different software.</p>

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>
