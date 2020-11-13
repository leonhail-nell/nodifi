
	  
<div class="section">
	
<!-- 	<h2 class="section-title">Getting Started</h2> -->
  
	<!-- item -->
	
	<div class="item" id="introduction">
	
		<h3 class="item-title">Filtering</h3>
		
		<div class="item-content">
			
			<p>Requests can be filtered using the <code>filter</code> query e.g. <strong>get</strong> <code>assets?filter[{attribute}]={value}</code>. You can also filter for multiple attributes e.g. <strong>get</strong> <code>assets?filter[{attribute1}]={value1}&filter[{attribute2}]={value2}</code></p>
			
			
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
					</tbody>
			    </table>
			 </div>
			
			
		</div>
	
	</div>
	  


</div>

	 
