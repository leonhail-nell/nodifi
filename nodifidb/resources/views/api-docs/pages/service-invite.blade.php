

<div class="section">
	<div class="item" id="introduction">

		<h3 class="item-title">Invite to Application</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The service provides a way for an app user to invite an additional user (existing or new) to edit his application.</p>
			 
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
						  <td><span class="resource-endpoint"><code>run/invite</code></span></td>
						  <td><span class="resource-description">Sends an email/sms to the additional applicant to edit an existing application.</span></td>
						  <td><a class="btn btn-tertiary" href="#example-post">Go To Example</a></td>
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
							<td><span class="resource-description">Required. Must be the <code>guid</code> of an existing application that the inviting user can access.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>email</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Required</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>redirect-url</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Optional. The url the user will be redirected to once clicking the link in the invite email or sms. The user password reset token is appended as a query variable. </span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>first-name</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Optional. Invitee first name.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>last-name</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Optional. Invitee last name.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>email-template</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
								Required if <code>sms-template</code> is null. 
								<br>
									Accepted values are:

									@include('api-docs.bits.resource-enum-list', ['enumValues' => ['tenant-default']])

								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>email</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
								Required if <code>email-template</code> is not null.
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>sms-template</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
								Required if <code>email-template</code> is null. 
								<br>
									Accepted values are:

									@include('api-docs.bits.resource-enum-list', ['enumValues' => ['tenant-default']])

								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>mobile-phone</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
								Required if <code>sms-template</code> is not null.
							</td>
						</tr>
					</tbody>
				</table>
				
			</div>

			 <h4>Example</h4>
			 
			 <div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/invite</code></span></h6>
				<p>
					<h5>Request body:</h5>
	
					<pre>
						<code>
@include('api-docs.resources.services.invite-to-app')
						</code>
					</pre>
				</p>
			
			
			</div>

		</div>	

	</div>
</div>
