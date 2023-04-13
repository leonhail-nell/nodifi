
	  
<div class="section">
	
<!-- 	<h2 class="section-title">Getting Started</h2> -->
  
	<!-- item -->
	
	<div class="item" id="introduction">
	
		<h3 class="item-title">Sorting</h3>
		
		<div class="item-content">
			
			<p>Requests can be sorted using the <code>sort</code> query e.g. <strong>get</strong> <code>people?sort={attribute}</code>. The sort order will be ascending by default. To switch to descending, prefix the attribute with a minus sign e.g. <strong>get</strong> <code>people?sort=-{attribute}</code>. Multiple fields can be sorted by adding additional sort queries. the sorting will be processed in the order they are listed in the query string.
			
			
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
				         <td><span class="filter-example-request"><code>people?sort=date-of-birth</code></span></td>
				         <td><span class="filter-example-description">Sorts people records in response by date-of-birth (ascending)</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>purchases?sort=-purchase-price</code></span></td>
				         <td><span class="filter-example-description">Sorts purchase records in response by purchase-price (descending)</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>addresses?sort=street-name,-street-number</code></span></td>
				         <td><span class="filter-example-description">Filters addresses by street-name (ascending) and then by street-number (descending)</span></td>
				      </tr>
					</tbody>
			    </table>
			 </div>
			
			
		</div>
	
	</div>
	  


</div>

	 
