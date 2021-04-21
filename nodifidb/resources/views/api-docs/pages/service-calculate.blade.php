<div class="section">

	<div class="item">

		<h3 class="item-title">Calculate</h3>

		<div class="item-content">

			<h4>Description</h4>
			The calculate service can be used to create a flattened representation of key data of your application, which is then stored in the <a href="<?php echo url(config('api.docs.path').'/resource-calculations') ?>">calculations</a> resource.</p>

			<p>
			<p class="mt-4 mb-4">
				Key data stored includes (but is not limited to):
				<ul>
					<li>The record id of the primary applicant</li>
					<li>The total loan amount (once all purchases, deposits, trade-ins etc have been taken into account)</li>
				</ul>
			</p>

			<p>For a full list of calculated values, see the attributes list on the <a href="<?php echo url(config('api.docs.path').'/resource-calculations') ?>">calculations</a> resource page.</p>

			<p>The <code>run-calculate</code> query can be used in combination with other queries. For example when used with the <code>include</code> query, the request will calculate the application's data and return the calculations record with the resulting values stored as attributes e.g. <code>applications/{application_id}?run-calculate&include=calculations</code>


			<p>These are detailed in the <a href="#resource-request">requests</a> section.</p>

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
							<td><span class="resource-endpoint"><code>applications/{id}?run-calculate</code></span></td>
							<td><span class="resource-description">Calculates the application in the backend.</span></td>
							<td><a class="btn btn-tertiary" href="#example-1">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>applications/{id}?run-calculate&include=calculation</code></span></td>
							<td><span class="resource-description">Calculates the application in the backend <b>and</b> includes the calculation in the payload.</span></td>
							<td><a class="btn btn-tertiary" href="#example-2">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-1">
				<h6><span class="example-method">Patch</span> <code>applications/{id}?run-calculate</code></span></h6>
				<p>

				Request body:

				@include('api-docs.resources.applications.blade.patch-application-calculate-request-body')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.applications.blade.get-application-calculate')

				</p>

			</div>

			<div class="example" id="example-2">
				<h6><span class="example-method">Patch</span> <code>applications/{id}?run-calculate&include=calculation</code></span></h6>
				<p>

				Request body:

				@include('api-docs.resources.applications.blade.patch-application-calculate-request-body')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.applications.blade.get-application-calculate-include')

				</p>

			</div>

		</div>

	</div>

</div>
