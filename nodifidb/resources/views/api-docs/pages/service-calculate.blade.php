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
							<td><span class="resource-endpoint"><code>run/calculate</code></span></td>
							<td><span class="resource-description">Calculates the application in the backend.</span></td>
							<td><a class="btn btn-tertiary" href="#example-1">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-1">
				<h6><span class="example-method">Patch</span> <code>applications/{id}?run-calculate</code></span></h6>
				<p>

				Request body:

				@include('api-docs.resources.services.calculate.request')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.services.calculate.response')

				</p>

			</div>

	</div>

</div>
