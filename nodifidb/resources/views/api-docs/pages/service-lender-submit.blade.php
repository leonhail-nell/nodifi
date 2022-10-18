<div class="section">

	<div class="item">

		<h3 class="item-title">Lender Submit</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Lender Submit service can submit an application directly to the lender. </p>
			<p style="margin-bottom: 20px;">
				<strong>NOTE :</strong> This service will submit applications to lenders in one of two ways:
				<ul>
					<li>Synchronously - when the <code>applications.target</code> is <strong>SET</strong> to Assister.</li>
					<li>Asynchronously - when the <code>applications.target</code> is <strong>NOT SET</strong> to Assister.</li>
				</ul>
			</p>
			@include('api-docs.bits.resource-headers', ['data' => $data])

			<h4 id="resource-request">Requests</h4>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Method</th>
							<th>Endpoint</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/lender-submit</code></span></td>
							<td><a class="btn btn-tertiary" href="#example-get-1">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>
			<h4>Attributes</h4>
			<div class="attributes" id="attributes">
					<table class="table table-striped table-sm v-align-top">
					<thead>
						<tr>
							<th>Attribute</th>
							<th>Data&nbsp;Type</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>

						<!-- Required Attributes -->

						<tr>
							<td><span class="resource-attribute"><code>application</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Required. Must be the <code>guid</code> of an existing application that the user can access.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>lender</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
								Required. Must be the <code>lender-quote-algorithms.slug</code> that have <code>api-</code> prefix.
								<br>
									Accepted values are:

									@include('api-docs.bits.resource-enum-list', ['enumValues' => ['api-personal-now-finance','api-personal-plenti','api-personal-society-one']])

								</span>
							</td>
						</tr>
					</tbody>
				</table>
				
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-get-1">
				<h6><span class="example-method">Post</span> <code>run/lender-submit</code></span></h6>
				<p>

				Request body:
				<pre>
@include('api-docs.resources.services.lender-submit.request')
				</pre>
				</p>
				<p>Response status: <code>200 OK</code></p>

				<p>Response body: (when lender submission is sync and successful)
				<pre>
@include('api-docs.resources.services.lender-submit.response-success')
				</pre>
				</p>
				
				<p>Response body: (when lender submission is sync and failed)
				<pre>
@include('api-docs.resources.services.lender-submit.response-failed')
				</pre>
				</p>
				
				<p>Response body: (when lender submission is async)
					<pre>
@include('api-docs.resources.services.lender-submit.response-dispatched')
					</pre>
					</p>

			</div>

		</div>

	</div>

</div>
