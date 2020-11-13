
	  
<div id="resource-relationships" class="section">
	
<!-- 	<h2 class="section-title">Getting Started</h2> -->
  
	<!-- item -->
	
	<div class="item" id="introduction">
	
		<h3 class="item-title">Relationships</h3>
		
		<div class="item-content">
			
			<h4 class="mb-5">Applications, Groups and FAM Resources</h4>
			<strong>An Application MUST belong to a Group</strong>
			<p>An application MUST be related to a group on its creation. So before you create an application, you will need to have a group to reference. Nodifi will set up a group. You should be able to fetch it via the the groups resource.</p>
			
			<strong>A FAM Resource MUST belong to an Application</strong>
			<p>A FAM (Finance Application Model) resource is any resource that houses data needed for a finance application e.g. loans, assets, addresses, people, businesses etc. These resources MUST be related to an application on their creation.</p>
			
			<h3>Related Resources</h3>
			<p>There are 2 primary ways to navigate to and retrieve related resources.</p>
			
			<ol>
				<li>
			<strong>Include Query</strong><br>
			Use the <code>include</code> query parameter to include related resources in the response document e.g.<br><code>applications/99?include=loan,assets,people</code> will return a document with the application record (id <code>99</code>) as the primary data and the related loan, assets and people records as the included data. See the <a href="https://jsonapi.org/" target="_blank">json:api</a> specification for more details.
				</li>
				<li>
			<strong>Related Resource Endpoint</strong><br>
			Any related resource can be targeted directly e.g. <code>applications/99/people</code> will return a document with all of the records that are related to application <code>99</code> via the people relationship, as the primary data. See the <a href="https://jsonapi.org/" target="_blank">json:api</a> specification for more details.
				</li>
			</ol>
		</div>
	
	</div>
	  


</div>

	 
