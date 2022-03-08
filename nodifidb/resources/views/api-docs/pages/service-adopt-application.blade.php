<div class="section">
	
	<div class="item">
	
		<h3 class="item-title">Adopt Application</h3>
		
		<div class="item-content">
			
			<h4>Description</h4>
			<p>
				The service provides a way for B2C users within your tenancy to adopt guest applications.<br>
				Requests to this service endpoint are inaccessible to B2B and guest users, and will return a <code>403 Forbidden</code> response.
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
				         <td><span class="resource-endpoint"><code>run/adopt</code></span></td>
				         <td><span class="resource-description">Adopt a guest application, associating it with the authenticated B2C user.</span></td>
				         <td><a class="btn btn-tertiary" href="#example-post">Go to Example</a></td>
				      </tr>
					</tbody>
			    </table>
			</div>
			 
			<h4>Examples</h4>

			<div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/adopt</code></span></h6>
				<p>
					
				Request body: 
				
				<pre>
					<code>
@include('api-docs.resources.adopt-application.post-request')
					</code>
				</pre>
				
				</p>
				
				<p>Response status: <code>200 OK</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.adopt-application.post-response')
					</code>
				</pre>
				
				</p>
				
			</div>
			
			<div class="example" id="example-post-2">
				<h6><span class="example-method">Post</span> <code>run/adopt</code></span></h6>
				
				<p>Request body:</p>
						
				<pre>
					<code>
@include('api-docs.resources.adopt-application.post-request')
					</code>
				</pre>
				
				<p>Response status: <code>422 Unprocessable Entity</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.adopt-application.post-response-owned-application')
					</code>
				</pre>
				
				</p>
				
			</div>

			<div class="example" id="example-post-2">
				<h6><span class="example-method">Post</span> <code>run/adopt</code></span></h6>
				
				<p>Request body:</p>
						
				<pre>
					<code>
@include('api-docs.resources.adopt-application.post-request')
					</code>
				</pre>
				
				<p>Response status: <code>422 Unprocessable Entity</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.adopt-application.post-response-missing-user')
					</code>
				</pre>
				
				</p>
				
			</div>

			@foreach (['B2B', 'Guest'] as $userType)
				<div class="example" id="example-post-2">
					<h6><span class="example-method">Post</span> <code>run/adopt</code></span></h6>
					
					<p>Request body:</p>
							
					<pre>
						<code>
@include('api-docs.resources.adopt-application.post-request')
						</code>
					</pre>
					
					<p>Response status: <code>403 Forbidden</code></p>
					
					<p>Response body:
							
					<pre>
						<code>
@include('api-docs.resources.adopt-application.post-response-invalid-request-user', ['type' => $userType])
						</code>
					</pre>
					
					</p>
					
				</div>
			</div>
		@endforeach
		
	</div>

</div>


