
<h4 class="pb-5">Headers</h4>

<h6><strong>As Guest</strong></h6>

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
	         <td><span class="resource-header-value"><code>application/json</code></span></td>
	         <td><span class="resource-header-description">Must be <code>application/json</code></span></td>
	      </tr>
		  <tr>
	         <td><span class="resource-header-key">Accept</span></td>
	         <td><span class="resource-header-value"><code>application/json</code></span></td>
	         <td><span class="resource-header-description">Must be <code>application/json</code></span></td>
	      </tr>
		</tbody>
    </table>
 </div>
 
<h6><strong>As Authenticated User</strong></h6>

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
	         <td><span class="resource-header-key">Authorization</span></td>
	         <td><span class="resource-header-value"><code>Bearer {token}</code></span></td>
	         <td><span class="resource-header-description">The bearer token as supplied using the authentication endpoint.</span></td>
	      </tr>
		  <tr>
	         <td><span class="resource-header-key">Content-Type</span></td>
	         <td><span class="resource-header-value"><code>application/json</code></span></td>
	         <td><span class="resource-header-description">Must be <code>application/json</code></span></td>
	      </tr>
		  <tr>
	         <td><span class="resource-header-key">Accept</span></td>
	         <td><span class="resource-header-value"><code>application/json</code></span></td>
	         <td><span class="resource-header-description">Must be <code>application/json</code></span></td>
	      </tr>
		</tbody>
    </table>
 </div>
 
<h4>Requests</h4>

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
		   	
	   	@foreach($data['examples'] as $example)
	   	
		  <tr>
	         <td><span class="resource-method">{{ $example['method'] }}</span></td>
	         <td><span class="resource-endpoint"><code>{{ $example['endpoint-dynamic'] }}</code></span></td>
	         <td><span class="resource-description">{{ $example['description'] }}</span></td>
	         <td><a class="btn btn-tertiary" href="#{{ $example['id'] }}">Go to Example</a></td>
	      </tr>
	      
	    @endforeach
		 
	      
		</tbody>
    </table>
 </div>

{{-- Dave Note: Relationships table - I might add this later

<h4>Relationships</h4>
 <div class="table-responsive mb-5">
    <table class="table table-striped table-sm">
	   <thead>
	      <tr>
	         <th>Relationship Name</th>
	         <th>Resource Type</th>
	         <th>One or Many</th>
	      </tr>
	   </thead>
	   <tbody>
	      <tr>
	         <td>application</td>
	         <td>applications</td>
	         <td>one</td>
	      </tr>
	      <tr>
	         <td>assets</td>
	         <td>assets</td>
	         <td>many</td>
	      </tr>
	      <tr>
	         <td>businesses</td>
	         <td>businesses</td>
	         <td>many</td>
	      </tr>
	      <tr>
	         <td>expenses</td>
	         <td>expenses</td>
	         <td>many</td>
	      </tr>
	      <tr>
	         <td>incomes</td>
	         <td>incomes</td>
	         <td>many</td>
	      </tr>
	      <tr>
	         <td>references</td>
	         <td>references</td>
	         <td>many</td>
	      </tr>
	      <tr>
	         <td>occupancies</td>
	         <td>occupancies</td>
	         <td>many</td>
	      </tr>
	      <tr>
	         <td>validations</td>
	         <td>validations</td>
	         <td>many</td>
	      </tr>
	   </tbody>
	</table>
</div>

--}}

<h4>Examples</h4>

@foreach ($data['examples'] as $example)

<div class="example" id="{{ $example['id'] }}">
	<h6><span class="example-method">{{ $example['method'] }}</span> <code>{{ $example['endpoint'] }}</code></span></h6>
	<p>
		
	Request body:
		
	@if($example['request'])
	
	<pre>
		<code>
{{ $example['request'] }}
		</code>
	</pre>
	
	@else
	N/A
	@endif
	</p>
	<p>Response status: <code>{{ $example['status'] }}</code></p>
	<p>Response body:
		
	@if($example['response'])
			
	<pre>
		<code>
{{ $example['response'] }}
		</code>
	</pre>
	
	@else
	N/A
	@endif
	</p>
	
</div>

@endforeach
			