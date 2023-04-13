<div class="section">

	<!-- item -->

	<div class="item" id="introduction">

		<h3 class="item-title">Init Statuses</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The init statuses service is a way to easily create the flow statuses and step statuses of the application, in a single request. This can be achieved via using the <code>run-init-statuses</code> query in a <strong>patch</strong> request e.g. <code>applications/{id}?run-init-statuses[flow]={slug}</code> where <code>{slug}</code> is the slug of the available flows.</p>
			<p>This can be used in combination with the <code>include</code> query to retrieve the newly created (flow statuses and step statuses).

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
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>applications/{id}?run-init-statuses[flow]={flow-slug}&include=flow-statuses,step-statuses</code></span></td>
							<td><span class="resource-description">Creates the flow status and step statuses of the flow specified by <code>{flow-slug}</code> for the application specified by <code>{id}</code> and includes the newly created related flow-statuses and step-statuses records.</span></td>
							<td><a class="btn btn-tertiary" href="#example-1">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>applications/{id}?run-init-statuses[flow]={flow-slug}&include=flow-statuses,step-statuses</code></span></td>
							<td><span class="resource-description">Creates the flow status and step statuses of the flow specified by <code>{flow-slug}</code> for the application specified by <code>{id}</code> and includes the newly created related flow-statuses and step-statuses records.</span></td>
							<td><a class="btn btn-tertiary" href="#example-2">Go to Example with entity</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-1">
				<h6><span class="example-method">Patch</span> <code>applications/1?run-init-statuses[flow]=my-example-flow&include=flow-statuses,step-statuses</code></span></h6>

				Request body:

				@include('api-docs.resources.services.init-statuses.request')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.services.init-statuses.response')

				</p>

			</div>

			<div class="example" id="example-2">
				<h6><span class="example-method">Patch</span> <code>applications/1?run-init-statuses[flow]=my-example-flow&include=flow-statuses,step-statuses</code></span></h6>

				Request body:

				@include('api-docs.resources.services.init-statuses.request-with-entity')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.services.init-statuses.response-with-entity')

				</p>

			</div>

		</div>

	</div>

</div>