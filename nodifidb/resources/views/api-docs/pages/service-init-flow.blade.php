

<div class="section">

<!-- 	<h2 class="section-title">Getting Started</h2> -->

	<!-- item -->

	<div class="item" id="introduction">

		<h3 class="item-title">Init Flow</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The init flow service is a way to easily create the flow status and step statuses of the application, in a single request. This can be achieved via using the <code>run-init-flow</code> query in a <strong>patch</strong> request e.g. <code>applications/{application_id}?run-init-flow[flow]={slug}</code> where <code>{slug}</code> is the slug of the available flows.</p>
			<p>This can be used in combination with the <code>include</code> query to retrieve the newly created (flow status and step statuses).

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
							<td><span class="resource-endpoint"><code>applications/{application_id}?run-init-flow[flow]=b2c-consumer-asset-3&nclude=flow-statuses,step-statuses</code></span></td>
							<td><span class="resource-description">Creates the flow status and step statuses of the flow b2c-consumer-asset-3 and includes the newly created related records.</span></td>
							<td><a class="btn btn-tertiary" href="#example-1">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-1">
				<h6><span class="example-method">Post</span> <code>applications/{application_id}?run-init-flow[flow]=b2c-consumer-asset-3&include=flow-statuses,step-statuses</code></span></h6>

				Request body:

				@include('api-docs.resources.services.init-flow.request')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.services.init-flow.response')

				</p>

			</div>


		</div>

	</div>

</div>