<div class="section">

    <div class="item" id="introduction">

        <h3 class="item-title">Meta</h3>

        <div class="item-content">
	        
			<p class="mb-3">Meta is non-standard meta-information that doesn't fit into the standard json:api resource schema (See more <a href="https://jsonapi.org/format/#document-meta">here</a>). In Nodifi API, meta is used:</p>

            <ul>
	            <li>In the response payload, to give additional information to the client.</li>
	            <li>In the request payload, to give additional instructions to the server.</li>
	        </ul>

			<h3 class="item-title">Examples</h3>
        
            <h4 class="item-title">Get (Index) Requests</h3>

            <p class="mb-4">The meta information on this kind of request contains <b>page</b> information.</p>
            
            @include('api-docs.getting-started.meta-top-level')

            <h4 class="item-title">In a Record's Relationships Property</h4>
            
			<p class="mb-4">The meta information on this means that the data for a record's relationship is <b>excluded</b> (See more information <a href="resources#relationship-data__excluded">here</a>).</p>

            @include('api-docs.getting-started.meta-relationship-excluded')

            <p class="mb-4">The meta information on this means that the data for a record's relationship is <b>filtered</b> (See more information <a href="resources#relationship-data__filtered">here</a>).</p>
            
            @include('api-docs.getting-started.meta-relationships-filtered')

            <h4 class="item-title">Patch Requests</h3>
	            
            <p class="mb-4">This meta is used to determine how to update a record's relationships (See more information <a href="resources#relationship-update-strategies">here</a>).</p>
            
            @include('api-docs.getting-started.meta-update-strategy')

        </div>
    </div>
</div>