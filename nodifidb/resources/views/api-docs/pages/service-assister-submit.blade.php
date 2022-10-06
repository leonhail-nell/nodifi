<div class="section">

	<div class="item">

		<h3 class="item-title">Assister Submit</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Assiter Submit service can submit an application directly to the assister. <br/><br/> It will also push data to <b>Saleforce</b> if the form is completed to all <b>all</b> flows that triggers this service but for <b>B2C</b>, only flows with <b>Invite</b> tag and the application has <b>Tick N Flick</b> lead.</p>
			{{-- <p style="margin-bottom: 20px;">
				<strong>NOTE :</strong> This service will submit applications to lenders in one of two ways:
				<ul>
					<li>Synchronously - when the <code>applications.target</code> is <strong>SET</strong> to Assister.</li>
					<li>Asynchronously - when the <code>applications.target</code> is <strong>NOT SET</strong> to Assister.</li>
				</ul>
			</p> --}}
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
							<td><span class="resource-endpoint"><code>run/assister-submit</code></span></td>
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
							<td><span class="resource-attribute"><code>set-target-only</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">
								It will set the target to <code>Assister</code> if the value is 1 and will not do anything else (except return a 200 OK). And if it is 0, it will run the service normally.
								</span>
							</td>
						</tr>
                        <tr>
							<td><span class="resource-attribute"><code>assister</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Required. Must be a assister slug. For example <code>nodifi-referral-hub</code></td>
						</tr>
                        <tr>
							<td><span class="resource-attribute"><code>flow</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Required. Must be a flow slug. For example <code>b2b-consumer-asset-5</code></td>
						</tr>
					</tbody>
				</table>
				
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-get-1">
				<h6><span class="example-method">Post</span> <code>run/assister-submit</code></span></h6>
				<p>

				Request body:
				<pre>
@include('api-docs.resources.services.assister-submit.request')
				</pre>
				</p>
				<p>Response status: <code>200 OK</code></p>

				<p>Response body: (when set-target-only is equals to 1 and successful)
				<pre>
@include('api-docs.resources.services.assister-submit.response-success')
				</pre>
				</p>

                <p>
                Request body: (with assister and flow in the payload)
                <pre>
@include('api-docs.resources.services.assister-submit.request-1')
                </pre>
                </p>
                <p>Response status: <code>200 OK</code></p>

                <p>Response body: (when set-target-only is equals to 0 and successful)
                <pre>
@include('api-docs.resources.services.assister-submit.response-success')
                </pre>
                </p>
				
				<p>Response body: (when assister and flow is not included in the payload)
				<pre>
@include('api-docs.resources.services.assister-submit.response-failed')
				</pre>
				</p>

			</div>

		</div>

	</div>

</div>
