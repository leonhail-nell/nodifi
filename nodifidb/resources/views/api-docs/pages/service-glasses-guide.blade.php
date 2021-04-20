<div class="section">

	<div class="item">

		<h3 class="item-title">Glasses-Guide</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Glasses-Guide is a third-party proxy service provides an easy way to search for motor vehicles that you may want to purchase. The different features available are the price breakdown and the vehicle specifications with an additional option to print the results. </p>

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
							<td><span class="resource-endpoint"><code>run/glasses-guide</code></span></td>
							<td><span class="resource-description">Runs the glasses guide proxy service.</span></td>
							<td><a class="btn btn-tertiary" href="#example-get-1">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-get-1">
				<h6><span class="example-method">Post</span> <code>run/glasses-guide</code></span></h6>
				<p>

				Request body:
				<pre>
				{
					"data": {
						"type": "glasses-guides",
						"attributes": {
							"input": {
								"end-point" : "GetKilometerAdjustment",
								"params" : {
									"actual-km": "8900",
									"average-km": 19000,
									"model-type-code": "A",
									"nvic": "04FW20"
								}
							}
						}
					}
				}
				</pre>
				</p>
				<p>Response status: <code>200 OK</code></p>

				<p>Response body:
				<pre>
				{
					"data": {
						"type": "glasses-guides",
						"attributes": {
							"output": {
								"adjustment-amount": "500",
								"adjusted-actual-km": "9000"
							}
						}
					}
				}
				</pre>
				</p>

			</div>

		</div>

	</div>

</div>
