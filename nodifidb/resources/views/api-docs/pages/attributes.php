
	  
<div class="section">
	
<!-- 	<h2 class="section-title">Getting Started</h2> -->
  
	<!-- item -->
	
	<div class="item" id="introduction">
	
		<h3 class="item-title">Attributes</h3>
		
		<div class="item-content">
			
			<p>Attributes are the essentially the properties of a resource. For a general summary, see the <a href="https://jsonapi.org/format/#document-resource-object-attributes">json:api</a> docs.</p>
			
			<h4>Calculated Attributes</h4>
		
			<p class="mt-4 mb-4">Calculated attributes are:
				<ul>
					<li>Calculated from existing values in the application and its related records.</li>
					<li>Calculated at time of request.</li>
					<li>Only found on the <a href="<?php echo url(config('api.docs.path').'/resource-applications') ?>">applications</a> resource.</li>
					<li>Identifiable via their <code>calculated-</code> prefix.</li>
					<li>Never stored or cached server-side.</li>
					<li>Read-only.</li>
				</ul>
			</p>
			
						
		</div>
	
	</div>
	
	  


</div>

	 
