<div class="section">

	<div class="item">

		<h3 class="item-title">Lender Submit</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Lender Submit service is a way to submit an application directly to the lender. </p>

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
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>applications/{id}?run-lender-submit&include=lender-submissions</code></span></td>
							<td><span class="resource-description">Runs the lender submit service.</span></td>
							<td><a class="btn btn-tertiary" href="#example-get-1">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-get-1">
				<h6><span class="example-method">Patch</span> <code>applications/{id}?run-lender-submit&include=lender-submissions</code></span></h6>
				<p>

				Request body:
				<pre>
@include('api-docs.resources.services.lender-submit.patch-request')
				</pre>
				</p>
				<p>Response status: <code>200 OK</code></p>

				<p>Response body:
				<pre>
 @include('api-docs.resources.services.lender-submit.response')
				</pre>
				</p>

			</div>

		</div>

	</div>

</div>
