<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucwords(str_replace("-"," ",$data['resource']['plural'])) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Read operations for the <code>{{ $data['resource']['plural'] }}</code> resource. Lender Quote Algorithms is a reference FAM resource.
			<br>
			Lender Quote Algorithms resource is sync to <a href="resource-lenders">Lenders</a> resource. Meaning, if new lender added to <a href="resource-lenders">Lenders</a> resource, another record will be also added to this resource.
			</p>
			
			<p style="margin-bottom: 20px;"><strong>NOTE :</strong> Its record is system generated. <code>lender-quote-algorithms.slug</code> will be the source of truth across all records.</p>
			

		    @include('api-docs.resources.lender-quote-algorithms.blade.structure', ['data' => $data])

			@include('api-docs.bits.resource', ['data' => $data])
			
		</div>

	</div>

</div>
