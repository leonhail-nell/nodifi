
<div class="section">
	
	<div class="item">
	
		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>
		
		<div class="item-content">
			
			<h4>Description</h4>
			<p>Operations for the {{ $data['resource']['plural'] }} resource. There are 2 ways to run a quote. These are detailed in the <a href="#resource-request">requests</a> section.</p>
			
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
				         <td><span class="resource-endpoint"><code>quotes</code></span></td>
				         <td><span class="resource-description">Runs a quote from a configuration supplied in the request body.</span></td>
				         <td><a class="btn btn-tertiary" href="#example-post">Go to Example</a></td>
				      </tr>
					  <tr>
				         <td><span class="resource-method">Get</span></td>
				         <td><span class="resource-endpoint"><code>applications/{app-id}/quotes</code></span></td>
				         <td><span class="resource-description">Runs a quote from the values existing in the application and supporting FAM records, specified by <code>{app-id}</code>.</span></td>
				         <td><a class="btn btn-tertiary" href="#example-get">Go to Example</a></td>
				      </tr>
					</tbody>
			    </table>
			</div>
			 
			<h4>Examples</h4>

			<div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>quotes</code></span></h6>
				<p>
					
				Request body: 
				
				<pre>
					<code>
@include('api-docs.resources.quotes.blade.post-request')
					</code>
				</pre>
				
				</p>
				
				<p>Response status: <code>200 OK</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.quotes.blade.response')
					</code>
				</pre>
				
				</p>
				
			</div>
			
			<div class="example" id="example-get">
				<h6><span class="example-method">Get</span> <code>applications/{app-id}/quotes</code></span></h6>
				<p>
					
				Request body: N/A
				
				</p>
				
				<p>Response status: <code>200 OK</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.quotes.blade.response')
					</code>
				</pre>
				
				</p>
				
			</div>
			
		</div>
		
	</div>

</div>


