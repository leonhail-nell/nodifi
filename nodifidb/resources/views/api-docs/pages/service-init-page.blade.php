

<div class="section">
	<div class="item" id="introduction">

		<h3 class="item-title">Init Page</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>This service initializes all the required data upon loading the web application. This loads the following: <code>Authenticated User</code>, <code>Authenticated User Roles</code>, <code>Authenticated User Settings</code>, <code>Authenticated User Groups</code>, <code>Tenant's Groups</code> and <code>Tenant's Active Theme</code></p>
			 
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
						  <td><span class="resource-endpoint"><code>run/init-page</code></span></td>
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
							<td><span class="resource-attribute"><code>type</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td>
								<span class="resource-description">Required.
									<br>
									Accepted values are:
									<ul>
										<li><code>init-page</code></li>
									</ul>
								</span>
							</td>
						</tr>
					</tbody>
				</table>
				
			</div>

			<br>
			
			<h4>Response Payload</h4>
			<p>
				The service returns <code>data</code> json object consisting these key:
				<code>user</code>,
				<code>user-roles</code>,
				<code>user-settings</code>,
				<code>user-groups</code>,
				<code>groups</code> and
				<code>active-theme</code>.
			</p>

			 <h4>Example</h4>
			 
			 <div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/init-page</code></span></h6>
				Request body:
				@include('api-docs.resources.services.init-page.request')

				<p>Response status: <code>200 Ok</code></p>
				<p>Response body:
					@include('api-docs.resources.services.init-page.response')
				</p>
			</div>
			
			</div>
		</div>	

	</div>
</div>
