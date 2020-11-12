
	  
<div class="section">
	
<!-- 	<h2 class="section-title">Getting Started</h2> -->
  
	<!-- item -->
	
	<div class="item" id="introduction">
	
		<h3 class="item-title">Values</h3>
		
		<div class="item-content">
			
			<p>Some fields will only accept values from a predefined list. These are documented below.</p>
			
			<h3>Mapping</h3>
			
			<p>These tables detail what fields use what value lists.</p>
			
			<h4>Addresses</h4>
			<div class="table-responsive mb-5">
			    <table class="table table-striped table-sm">
				   	<thead>
				      <tr>
				         <th>Field</th>
				         <th>List</th>
				         <th></th>
				      </tr>
				   	</thead>
				   	<tbody>
					  <tr>
				         <td><span class="values-mapping-field"><code>state</code></span></td>
				         <td><span class="values-mapping-list">States</span></td>
						 <td><a class="btn btn-tertiary values-mapping-link" href="#value-list-states">Go to List</a></td>
				      </tr>
					  <tr>
				         <td><span class="values-mapping-field"><code>country</code></span></td>
				         <td><span class="values-mapping-list">Countries</span></td>
						 <td><a class="btn btn-tertiary values-mapping-link" href="#value-list-countries">Go to List</a></td>
				      </tr>
					</tbody>
			    </table>
			 </div>
			 
			 
			<h4>Assets</h4>
			<div class="table-responsive mb-5">
			    <table class="table table-striped table-sm">
				   	<thead>
				      <tr>
				         <th>Field</th>
				         <th>List</th>
				         <th></th>
				      </tr>
				   	</thead>
				   	<tbody>
					  <tr>
				         <td><span class="values-mapping-field"><code>financial-institution</code></span></td>
				         <td><span class="values-mapping-list">Financial Institutions</span></td>
						 <td><a class="btn btn-tertiary values-mapping-link" href="#value-list-financial_institutions">Go to List</a></td>
				      </tr>
				      
					</tbody>
			    </table>
			 </div>
			 
			<h3>Value Lists</h3>
		
			@foreach($data['values'] as $key => $value)
				
				<h4 id="value-list-{{ $key }}">{{ \App\Http\Helpers\DataHelpers::toTitleCase($key) }}</h4>
				<ul class="values-list">
				@foreach($value as $v)
					<li><code>{{ $v }}</code></li>
				@endforeach
				</ul>
			
			@endforeach
			
		</div>
	
	</div>
	  


</div>

	 
