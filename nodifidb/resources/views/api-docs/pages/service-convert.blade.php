<div class="section">

	<div class="item">

		<h3 class="item-title">Convert</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Convert service provides users the ability to change the application type from inside an application. This can be achieved via using the <code>run/convert</code> route in a <strong>post</strong> request. The list of application types which you can convert to can be found here <a href="<?php echo url(config('api.docs.path').'/values#value-list-application_types') ?>">Application Types</a></p>
			<p>When this route is run, the API will dismantle any existing top-level applicant, partnership or trust (excluding company) structures, create and set the necessary records and data and also runs the calculate service which can be seen here <a href="<?php echo url(config('api.docs.path').'/service-calculate') ?>">calculate</a></p>.

			@include('api-docs.bits.resource-headers', ['data' => $data])

			<h4 id="resource-request">Requests</h4>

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
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a consumer joint app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-1">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a commercial company app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-2">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-post-1">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>
				{
					"data": {
						"to": "consumer-joint",
						"application-id": {application_id},
						"applicant-1-id": {applicant_1_id},
						"applicant-2-id": {applicant_2_id}
					}
				}
				</pre>

				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

			<div class="example" id="example-post-2">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>
				{
					"data": {
						"to": "commercial-company",
						"application-id": {application_id},
						"applicant-1-id": {applicant_1_id}
					}
				}
				</pre>
				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

		</div>

	</div>

</div>
