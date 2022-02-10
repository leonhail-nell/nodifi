<div class="section">
	
	<div class="item">
	
		<h3 class="item-title">Register User</h3>
		
		<div class="item-content">
			
			<h4>Description</h4>
			<p>The service provides a way for you to register a new B2C user in your tenancy.</p>
			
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
				         <td><span class="resource-endpoint"><code>run/register-user</code></span></td>
				         <td><span class="resource-description">Creates a new user with the configuration supplied in the request body.</span></td>
				         <td><a class="btn btn-tertiary" href="#example-post">Go to Example</a></td>
				      </tr>
					</tbody>
			    </table>
			</div>
			 
			<h4>Examples</h4>

			<div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/register-user</code></span></h6>
				<p>
					
				Request body: 
				
				<pre>
					<code>
@include('api-docs.resources.register-user.post-request')
					</code>
				</pre>
				
				</p>
				
				<p>Response status: <code>201 Created</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.register-user.post-response')
					</code>
				</pre>
				
				</p>
				
			</div>
			
			<div class="example" id="example-post-2">
				<h6><span class="example-method">Post</span> <code>run/register-user</code></span></h6>
				
				<p>Request body:</p>
						
				<pre>
					<code>
@include('api-docs.resources.register-user.post-request-missing-firstname')
					</code>
				</pre>
				
				<p>Response status: <code>422 Unprocessable Entity</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.register-user.post-response-missing-firstname')
					</code>
				</pre>
				
				</p>
				
			</div>

			<div class="example" id="example-post-2">
				<h6><span class="example-method">Post</span> <code>run/register-user</code></span></h6>
				
				<p>Request body:</p>
						
				<pre>
					<code>
@include('api-docs.resources.register-user.post-request-missing-lastname')
					</code>
				</pre>
				
				<p>Response status: <code>422 Unprocessable Entity</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.register-user.post-response-missing-lastname')
					</code>
				</pre>
				
				</p>
				
			</div>

			<div class="example" id="example-post-2">
				<h6><span class="example-method">Post</span> <code>run/register-user</code></span></h6>
				
				<p>Request body:</p>
						
				<pre>
					<code>
@include('api-docs.resources.register-user.post-request-missing-email')
					</code>
				</pre>
				
				<p>Response status: <code>422 Unprocessable Entity</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.register-user.post-response-missing-email')
					</code>
				</pre>
				
				</p>
				
			</div>

			<div class="example" id="example-post-2">
				<h6><span class="example-method">Post</span> <code>run/register-user</code></span></h6>
				
				<p>Request body:</p>
						
				<pre>
					<code>
@include('api-docs.resources.register-user.post-request-invalid-email')
					</code>
				</pre>
				
				<p>Response status: <code>422 Unprocessable Entity</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.register-user.post-response-invalid-email')
					</code>
				</pre>
				
				</p>
				
			</div>
		</div>
		
	</div>

</div>


