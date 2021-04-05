
	  
<div class="section">
	
<!-- 	<h2 class="section-title">Getting Started</h2> -->
  
	<!-- item -->
	
	<div class="item" id="introduction">
	
		<h3 class="item-title">Pagination</h3>
		
		<div class="item-content">
			
			<p>Requests will be paginated by default. You will see information about the pagination in the <code>meta</code> object in the response document e.g.</p>
			
			<pre><code>
"meta": {
    "page": {
        "current-page": 2,
        "per-page": 15,
        "from": 16,
        "to": 30,
        "total": 42,
        "last-page": 3
    }
},
			</code></pre>
			
			<p>You can specify the pagination info using the <code>page[size]</code> and <code>page[number]</code> queries e.g. <code>applications?page[size]=30&page[number]=3</code></p>
			
		</div>
	
	</div>
	  


</div>

	 
