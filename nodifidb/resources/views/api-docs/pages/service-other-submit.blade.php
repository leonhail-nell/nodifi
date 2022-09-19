

<div class="section">
	<div class="item" id="introduction">

		<h3 class="item-title">Other Submit</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>
				The service updates the application target to <code>Other</code>, status to <code>Submitted</code>, stage to <code>Submitted to Lender</code> and submitted_to_lender_date to <code><?php echo now()->toDateString() ?> (current date)</code>. <br>
				Meanwhile for the Application's Loan; other_lender_name to <code>`name` from request payload</code> and actual_lender_reference to <code>`reference` from request payload if present</code> <br>
				This is to cater for when a broker uses Nodifi to write their own application. <br>
				Which whenever they want to submit to a lender that we don't have any integration for and they don't want to send the deal to us. <br>
				Instead they may wish to manually copy accoss the data from the Nodifi platform into the lender system of their choice.
			</p>
			 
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
						  <td><span class="resource-endpoint"><code>run/other-submit</code></span></td>
						  <td><span class="resource-description">Returns a json object.</span></td>
						  <td><a class="btn btn-tertiary" href="#example-post">Go To Example</a></td>
					   </tr>
					</tbody>
				 </table>
			 </div>
			

			<h4>Request Payload</h4>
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
							<td><span class="resource-attribute"><code>name</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Required. Must be the name of the other lender.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>reference</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Optional. Reference for the actual lender.</span></td>
						</tr>
					</tbody>
				</table>
				
			</div>

			<br>
			
			<h4>Response Payload</h4>
			<p>
				The service returns a generic response that specifies that the service is ran.
			</p>

			 <h4>Example</h4>
			 
			 <div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/other-submit</code></span></h6>
				Request body:
				@include('api-docs.resources.services.other-submit.request')

				<p>Response status: <code>200 Ok</code></p>
				<p>Response body:
					@include('api-docs.resources.services.other-submit.response')
				</p>
			</div>
			
			</div>
		</div>	

	</div>
</div>
