
<div class="section">
	
	<div class="item">
	
		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>
		
		<div class="item-content">
			
			<h4>Description</h4>
			<p>Operations for the {{ $data['resource']['plural'] }} service. There are 2 ways to use the {{ $data['resource']['plural'] }} service. Search via ABN or search random. These are detailed in the <a href="#resource-request">requests</a> section.</p>
			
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
				         <td><span class="resource-endpoint"><code>run/abn-lookup</code></span></td>
				         <td><span class="resource-description">Runs the ABN lookup from a configuration supplied in the request body.</span></td>
				         <td><a class="btn btn-tertiary" href="#example-post">Go to Example</a></td>
				      </tr>
					</tbody>
			    </table>
			</div>
			 
			<h4>Examples</h4>

			<div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/abn-lookup</code></span></h6>
				<p>
					
				Request body: 
				
				<pre>
					<code>
@include('api-docs.resources.abn-lookups.blade.post-request-1')
					</code>
				</pre>
				
				</p>
				
				<p>Response status: <code>200 OK</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.abn-lookups.blade.post-response-1')
					</code>
				</pre>
				
				</p>
				
			</div>
			
			<div class="example" id="example-post-2">
				<h6><span class="example-method">Post</span> <code>run/abn-lookup</code></span></h6>
				
				<p>Request body:</p>
						
				<pre>
					<code>
@include('api-docs.resources.abn-lookups.blade.post-request-2')
					</code>
				</pre>
				
				<p>Response status: <code>200 OK</code></p>
				
				<p>Response body:
						
				<pre>
					<code>
@include('api-docs.resources.abn-lookups.blade.post-response-2')
					</code>
				</pre>
				
				</p>
				
			</div>
			
		</div>
		
	</div>

</div>


