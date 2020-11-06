
	  
<div class="section">
	
<!-- 	<h2 class="section-title">Getting Started</h2> -->
	  
	<!-- item -->
	
	<div class="item" id="authentication">
	
		<h3 class="item-title">Authentication</h3>
		
		<div class="item-content">
			
			<p>Nodifi API can be consumed via an authenticated user or as a guest (no authentication).</p>

			<h4>Authenticated Users</h4>
			<p>When using the API with authentication, any created records are associated with your user and are protected (other users or guests can not access them).</p>
			
			<h4>Guests</h4>
			<p>Guest access still requires a client secret, but does not require the authentication or generation of a user token. Guest access allows you to CRUD unprotected data. We will be adding authorisation that will restrict this access to users that belong to particular groups or have particular roles and permissions. For now any guest data is accessible to anyone with access to your tenant (has your client secret).</p>
			
			<h3>How to Authenticate</h3>
			<p>Generate your token as per below. Once you have your token, include it in the headers for any subsequent request. This is detailed further in the documentation for each individual resource.</p>
			
			<h4 class="pb-5">Request</h4>

			<h6><strong>Endpoint</strong></h6>
			
			 <div class="table-responsive mb-5">
			    <table class="table table-striped table-sm">
				   	<thead>
				      <tr>
				         <th>Method</th>
				         <th>Endpoint</th>
				         <th>Description</th>
				      </tr>
				   	</thead>
				   	<tbody>
					   	
				   	
					  <tr>
				         <td><span class="resource-method">Post</span></td>
				         <td><span class="resource-endpoint"><code>oauth/token</code></span></td>
				         <td><span class="resource-description">Generates and returns bearer token.</span></td>
				      </tr>
				      
					</tbody>
			    </table>
			 </div>
			
			<h6><strong>Headers</strong></h6>

			 <div class="table-responsive mb-5">
			    <table class="table table-striped table-sm">
				   	<thead>
				      <tr>
				         <th>Key</th>
				         <th>Value</th>
				         <th>Description</th>
				      </tr>
				   	</thead>
				   	<tbody>
					  <tr>
				         <td><span class="resource-header-key">Content-Type</span></td>
				         <td><span class="resource-header-value"><code>application/x-www-form-urlencoded</code></span></td>
				         <td><span class="resource-header-description">Must be <code>application/x-www-form-urlencoded</code></span></td>
				      </tr>
					</tbody>
			    </table>
			 </div>
			
			
			<h6><strong>Body</strong></h6>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
				   	<thead>
				      <tr>
				         <th>Key</th>
				         <th>Value</th>
				         <th>Description</th>
				      </tr>
				   	</thead>
				   	<tbody>
					  <tr>
				         <td><span class="resource-header-key">client_id</span></td>
				         <td><span class="resource-header-value"><code>{client_id}</code></span></td>
				         <td><span class="resource-header-description">You client id. This will be provided by Nodifi.</span></td>
				      </tr>
					  <tr>
				         <td><span class="resource-header-key">client_secret</span></td>
				         <td><span class="resource-header-value"><code>{client_secret}</code></span></td>
				         <td><span class="resource-header-description">You client secret. This will be provided by Nodifi.</span></td>
				      </tr>
					  <tr>
				         <td><span class="resource-header-key">username</span></td>
				         <td><span class="resource-header-value"><code>{username}</code></span></td>
				         <td><span class="resource-header-description">You username. This will be provided by Nodifi.</span></td>
				      </tr>
					  <tr>
				         <td><span class="resource-header-key">password</span></td>
				         <td><span class="resource-header-value"><code>{password}</code></span></td>
				         <td><span class="resource-header-description">You password. This will be provided by Nodifi.</span></td>
				      </tr>
					  <tr>
				         <td><span class="resource-header-key">grant_type</span></td>
				         <td><span class="resource-header-value"><code>password</code></span></td>
				         <td><span class="resource-header-description">Must be <code>password</code></span></td>
				      </tr>
					</tbody>
				</table>
			</div>

			<h4 class="pb-5">Response</h4>

			<h6><strong>Body</strong></h6>			
			
			<pre>
			<code>
{
    "token_type": "Bearer",
    "expires_in": {timestamp},
    "access_token": {token}
}</code>
			</pre>
			
		</div>
	
	</div>

</div>

	 
