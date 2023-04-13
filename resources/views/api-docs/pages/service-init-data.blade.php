<div class="section">

	<div class="item">

		<h3 class="item-title">Init Data</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Init data service initializes the "what" based on the supplied "type" in the request.</p>
			<p>We will also require inputs based on the type (e.g. in init-flow type, application guid and slug are required) in the request body. See <td><a href="#example-1">this</a></td>.
			<h4 class="pb-5">List of (currently available) Types</h4>

			<div class="table-responsive mb-5">
			<table class="table table-striped table-sm">
				<thead>
					<tr>
						<th>Slug</th>
						<th>Description</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><span class="type"><code>init-flow</code></span></td>
						<td><span class="resource-description">Initializes the flow in 1 request.</span></td>
					</tr>
					{{--  <tr>
						<td><span class="resource-endpoint"><code>init-steps</code></span></td>
						<td><span class="resource-description">Initializes the steps in 1 request.</span></td>
					</tr>
					<tr>
						<td><span class="resource-endpoint"><code>init-components</code></span></td>
						<td><span class="resource-description">Initializes the components in 1 request.</span></td>
					</tr>  --}}
				</tbody>
			</table>
			</div>

			<h4 id="resource-request">Sample Requests</h4>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Method</th>
							<th>Endpoint</th>
							<th>Description</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/init-data</code></span></td>
							<td><span class="resource-description">Initializes the what based on the type supplied.</span></td>
							<td><a class="btn btn-tertiary" href="#example-1">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-1">
				<h6><span class="example-method">Post</span> <code>run/init-data</code></span></h6>
				Request body:

				@include('api-docs.resources.services.init-data.request-with-entity')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.services.init-data.response-with-entity')

				</p>

				</p>

			</div>

		</div>

	</div>

</div>