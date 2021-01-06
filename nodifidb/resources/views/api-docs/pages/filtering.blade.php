
	  
<div class="section">
	
<!-- 	<h2 class="section-title">Getting Started</h2> -->
  
	<!-- item -->
	
	<div class="item" id="introduction">
	
		<h3 class="item-title">Filtering</h3>
		
		<div class="item-content">
			
			<p>Requests can be filtered using the <code>filter</code> query e.g. <strong>get</strong> <code>assets?filter[{attribute}]={value}</code>. You can also filter for multiple attributes e.g. <strong>get</strong> <code>assets?filter[{attribute1}]={value1}&filter[{attribute2}]={value2}</code></p>
			
			<p>Requests can be filtered by related records e.g. <strong>get</strong> <code>assets?filter[{relationship}]={related record id}</code>. You can filter by multiple relationships (just like attributes) and for multiple records in each relationship using comma separated values e.g. <strong>get</strong> <code>assets?filter[{relationship}]={related record id},{related record id},{related record id}</code>.</p>
			
			<h4 class="pb-3">Examples</h4>
			
			 <div class="table-responsive mb-5">
			    <table class="table table-striped table-sm">
				   	<thead>
				      <tr>
				         <th>Request</th>
				         <th>Description</th>
				      </tr>
				   	</thead>
				   	<tbody>
					  <tr>
				         <td><span class="filter-example-request"><code>applications?filter[guid]=b666a296-4686-4eec-9b07-f82704ee627c</code></span></td>
				         <td><span class="filter-example-description">Filters applications by guid</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>people?filter[first-name]=John&filter[last-name]=Smith</code></span></td>
				         <td><span class="filter-example-description">Filters for people named John Smith</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>loans?filter[lead-loan-amount]=55000</code></span></td>
				         <td><span class="filter-example-description">Filters for loans with a $55,000 loan amount</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>applications?filter[users]=11</code></span></td>
				         <td><span class="filter-example-description">Filters for applications that are related to users id 11</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>applications?filter[creator]=22</code></span></td>
				         <td><span class="filter-example-description">Filters for applications who's creator is users id 22. Note that <code>creator</code> is the name of the relationship on the <code>applications</code> resource, as opposed to being the related resource name <code>users</code></span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>assets?filter[application]=88,99</code></span></td>
				         <td><span class="filter-example-description">Filters for assets that belong to application id 88 or 99. Note that <code>application</code> is the name of the relationship on the <code>assets</code> resource, as opposed to being the related resource name <code>applications</code></span></td>
				      </tr>
					</tbody>
			    </table>
			 </div>
			
			
		</div>
	
	</div>
	  


</div>

	 
