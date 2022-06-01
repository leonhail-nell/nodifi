<div class="section">

	<div class="item">

		<h3 class="item-title">Lixi Transaction</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Lixi Transaction service accepts valid Lixi Package data and creates corresponding Nodifi resources.</p>

			<h4 class="pb-5">Currently support transaction types</h4>

			<div class="table-responsive mb-5">
			<table class="table table-striped table-sm">
				<thead>
					<tr>
						<th>Transaction</th>
						<th>Minimum Version</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><span class="type"><code>CAL</code></span></td>
						<td><span class="resource-description">2.6.35</span></td>
					</tr>
				</tbody>
			</table>
			</div>

			<h4 id="failed-requests">Failed requests</h4>
			<p>
				All requests to the Lixi Transaction service will be tagged with an <code>X-Request-ID</code> HTTP header, which may be referenced in scenarios where requests return validation errors i.e. <code>422 Unprocessable Entity</code>.<br>
				You may supply an <code>X-Request-ID</code> header with your request, which will be preserved for the request. The request ID may be used for troubleshooting of tranaction requests.
			</p>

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
							<td><span class="resource-endpoint"><code>run/lixi-transaction</code></span></td>
							<td><span class="resource-description">Initialises an application for the given Lixi package</span></td>
							<td><a class="btn btn-tertiary" href="#example-1">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-1">
				<h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
				Request body:

				@include('api-docs.resources.services.lixi-transaction.request')

				<p>Response status: <code>201 Created</code></p>

				<p>Response body:

				@include('api-docs.resources.services.lixi-transaction.response')

				</p>

				</p>

			</div>

			<div class="example" id="example-2">
				<h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
				Request body:

				@include('api-docs.resources.services.lixi-transaction.request-with-version-error')

				<p>Response status: <code>422 Unprocessable Entity</code></p>

				<p>Response body:

					@include('api-docs.resources.services.lixi-transaction.response-with-version-error')

				</p>

				</p>

			</div>

			<div class="example" id="example-3">
				<h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
				Request body:

				@include('api-docs.resources.services.lixi-transaction.request-with-type-error')

				<p>Response status: <code>422 Unprocessable Entity</code></p>

				<p>Response body:

					@include('api-docs.resources.services.lixi-transaction.response-with-type-error')

				</p>

				</p>

			</div>

			<div class="example" id="example-4">
				<h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
				Request body:

				@include('api-docs.resources.services.lixi-transaction.request-with-package-error')

				<p>Response status: <code>422 Unprocessable Entity</code></p>

				<p>Response body:

					@include('api-docs.resources.services.lixi-transaction.response-with-package-error')

				</p>

				</p>

			</div>

			<div class="example" id="example-5">
				<h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
				Request body:

				@include('api-docs.resources.services.lixi-transaction.request-with-package-error-2')

				<p>Response status: <code>422 Unprocessable Entity</code></p>

				<p>Response body:

					@include('api-docs.resources.services.lixi-transaction.response-with-package-error-2')

				</p>

				</p>

			</div>
		</div>

	</div>

</div>

