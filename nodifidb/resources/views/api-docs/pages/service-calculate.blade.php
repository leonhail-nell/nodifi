
<div class="section">

	<div class="item">

		<h3 class="item-title">Calculate</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>TODO. These are detailed in the <a href="#resource-request">requests</a> section.</p>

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
				         <td><span class="resource-method">Get</span></td>
				         <td><span class="resource-endpoint"><code>applications/{id}?run-calculate</code></span></td>
				         <td><span class="resource-description">Calculates the application in the backend.</span></td>
				         <td><a class="btn btn-tertiary" href="#example-get-1">Go to Example</a></td>
				      </tr>
					  <tr>
				         <td><span class="resource-method">Get</span></td>
				         <td><span class="resource-endpoint"><code>applications/{id}?run-calculate&include=calculation</code></span></td>
				         <td><span class="resource-description">Calculates the application in the backend <b>and</b> includes the calculation in the payload.</span></td>
				         <td><a class="btn btn-tertiary" href="#example-get-2">Go to Example</a></td>
				      </tr>
					</tbody>
			    </table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-get-1">
				<h6><span class="example-method">Get</span> <code>applications/{id}?run-calculate</code></span></h6>
				<p>

				Request body: N/A

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.applications.blade.get-application-calculate')

				</p>

			</div>

			<div class="example" id="example-get-2">
				<h6><span class="example-method">Get</span> <code>applications/{id}?run-calculate&include=calculation</code></span></h6>
				<p>

				Request body: N/A

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.applications.blade.get-application-calculate-include')

				</p>

			</div>

		</div>

	</div>

</div>
