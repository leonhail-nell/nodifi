
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Create / Update operations for the {{ $data['resource']['plural'] }} resource. </p>

			<p><b>NOTE:</b> For this to work, the related application must be submitted and is confirmed.</p>

			<p>When creating or updating this resource, you should only pass a value for the <code>sf-comment-body</code> (See POST example). Other fields shouldn't be populated as those will be system-generated.</p>

			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>
