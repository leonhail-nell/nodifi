

<div class="section">

<!-- 	<h2 class="section-title">Getting Started</h2> -->

	<!-- item -->

	<div class="item" id="authentication">

		<h3 class="item-title">Authentication</h3>

		<div class="item-content">

			<p>Nodifi API can be consumed via an authenticated user or as a guest.</p>

			<h4>Authenticated Users</h4>
			<p>User access uses the <code>password</code> grant type to authenticate. It requires a <code>client_id</code>, <code>client_secret</code>, <code>username</code> and <code>password</code>. When using the API as an authenticated user, any created records are associated with your user and are protected (other users or guests can not access them without your permission or a superior level of authorisation).</p>

			<h4>Guests</h4>
			<p>Guest access uses the <code>client_credentials</code> grant type to authenticate and is the lowest level of access. It requires a <code>client_id</code> and <code>client_secret</code>, but does not require a <code>username</code> or <code>password</code>.</p>
			
			<h4>Guests Applications and Keys</h4>
			
			<ul style="margin-bottom:50px; margin-top:40px;">
				<li>A guest can create guest applications (applications that don't belong to any user).</li>
				<li>Given that the applications have no user, they can not be protected by user authorisation logic.</li>
				<li>Instead, they are protected by their <code>guid</code> (a 32 digit number that is virtually impossible to guess).</li>
				<li>Once the application is created, a guest or a registered user can use the <code>guid</code> as a key when requesting access for further CRUD operations.</li>
				<li>The application's <code>guid</code> key is also required for access to any <a href="help-glossary#fam">FAM</a> record belonging to the application.</li>
				<li>Users with higher authorisation levels can access guest applications without using a key.</li>
				<li>Keys are not needed for access to user applications (applications that belong to a user), as their access is controlled by user authorisation logic.</li>
				<li><strong>Read more about keys <a href="modifier-keys">here</a>.</strong></li>
			</ul>

			<h3>Requesting a User Token</h3>
			<p>Generate your user token as per below. Once you have your token, include it in the headers for any subsequent request. This is detailed further in the documentation for each individual resource.</p>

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
				         <td><span class="resource-header-description">Your client id. This will be provided by Nodifi.</span></td>
				      </tr>
					  <tr>
				         <td><span class="resource-header-key">client_secret</span></td>
				         <td><span class="resource-header-value"><code>{client_secret}</code></span></td>
				         <td><span class="resource-header-description">Your client secret. This will be provided by Nodifi.</span></td>
				      </tr>
					  <tr>
				         <td><span class="resource-header-key">username</span></td>
				         <td><span class="resource-header-value"><code>{username}</code></span></td>
				         <td><span class="resource-header-description">Your username. This will be provided by Nodifi.<br><strong>Note:</strong> You can also use your user <strong>email</strong> for this value.</span></td>
				      </tr>
					  <tr>
				         <td><span class="resource-header-key">password</span></td>
				         <td><span class="resource-header-value"><code>{password}</code></span></td>
				         <td><span class="resource-header-description">Your password. This will be provided by Nodifi.</span></td>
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
    "access_token": {user token}
}</code>
			</pre>




			<h3>Requesting a Guest Token</h3>
			<p>Generate your guest token as per below. Once you have your token, include it in the headers for any subsequent request. This is detailed further in the documentation for each individual resource.</p>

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
				         <td><span class="resource-header-description">Your client id. This will be provided by Nodifi.</span></td>
				      </tr>
					  <tr>
				         <td><span class="resource-header-key">client_secret</span></td>
				         <td><span class="resource-header-value"><code>{client_secret}</code></span></td>
				         <td><span class="resource-header-description">Your client secret. This will be provided by Nodifi.</span></td>
				      </tr>
					  <tr>
				         <td><span class="resource-header-key">grant_type</span></td>
				         <td><span class="resource-header-value"><code>client_credentials</code></span></td>
				         <td><span class="resource-header-description">Must be <code>client_credentials</code></span></td>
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
    "access_token": {guest token}
}</code>
			</pre>




		</div>

	</div>

</div>
