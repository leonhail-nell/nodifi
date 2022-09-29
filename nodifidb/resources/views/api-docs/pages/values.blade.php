@php
	use Illuminate\Support\Str;
	use \App\Http\Helpers\DataHelpers;
@endphp

<div class="section">

<!-- 	<h2 class="section-title">Getting Started</h2> -->

	<!-- item -->

	<div class="item" id="introduction">

		<h3 class="item-title">Enums</h3>

		<div class="item-content">

			<p>Some fields will only accept values from a predefined list. These are documented below.</p>

			<h3>Resource Fields</h3>

			<p>These tables detail what resource fields use what value lists.</p>

			@foreach($data['values']['mapping'] as $resource => $mapping)
				<h4>{{ $resource }}</h4>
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
							@foreach ($mapping as $field => $picklist)
								@php
									$field = DataHelpers::toKebabCase($field);
									$mappingList = DataHelpers::toTitleCase( str_replace('.', ' ', $picklist));
								@endphp
								
								@if($picklist == "sub_asset_types")
									<tr>
										<td><span class="values-mapping-field"><code>{{ $field }}</code></span></td>
										<td><span class="values-mapping-list">{{ $mappingList }} <br> <b>Note:</b> This field is conditional on the <code>asset-type</code> field's value. See <a href='http://nodifi.dat.test/api/docs/v1/service-quote#conditionally-required-attributes' target='_self'>Conditionally Required Attributes</a> under <strong>Services >> Quote</strong> for details.</span></td>
										<td><a class="btn btn-tertiary values-mapping-link" href="http://nodifi.dat.test/api/docs/v1/service-quote#conditionally-required-attributes">Go to List</a></td>
									</tr>
								@elseif($picklist == 'lender_quote_algorithm_slugs')
									<tr>
										<td><span class="values-mapping-field"><code>{{ $field }}</code></span></td>
										<td><span class="values-mapping-list">{{ $mappingList }}</td>
										<td><a class="btn btn-tertiary values-mapping-link" href="http://nodifi.dat.test/api/docs/v1/resource-lender-quote-algorithms" target="_blank">Go to List</a></td>
									</tr>
								@else
									<tr>
										<td><span class="values-mapping-field"><code>{{ $field }}</code></span></td>
										<td><span class="values-mapping-list">{{ $mappingList }}</span></td>
										<td><a class="btn btn-tertiary values-mapping-link" href="#value-list-{{$picklist}}">Go to List</a></td>
									</tr>
								@endif
							@endforeach
						</tbody>
					</table>
				</div>
			@endforeach
			
			{{-- Dave Note: ATM the only service documented here is the quote, which is now documented more comprehensively on the quote service page. In future, we will likely move all enum definitions to be listed on their individual service and resource pages. 
			
			<h3>Service Fields</h3>
			
			<p>These tables detail what service fields use what value lists.</p>
			
			@foreach($data['values']['services-fields'] as $service => $fields)
				<h4>{{ $service }}</h4>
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
							@foreach ($fields as $field => $picklist)
								@php
									$field = DataHelpers::toKebabCase($field);
									$mappingList = DataHelpers::toTitleCase($picklist);
								@endphp
								<tr>
									<td><span class="values-mapping-field"><code>{{ $field }}</code></span></td>
									<td><span class="values-mapping-list">{{ $mappingList }}</span></td>
									<td><a class="btn btn-tertiary values-mapping-link" href="#value-list-{{$picklist}}">Go to List</a></td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			@endforeach
			
			--}}
			
			<h3>Enum Value Lists</h3>

			@foreach($data['values']['picklist'] as $name => $items)
				
				@if(count($items) == count($items, COUNT_RECURSIVE))
					<hr class="my-5">
					<a class="anchor" id="value-list-{{ $name }}" href="#"></a>
					<!-- <h4 id="value-list-{{ $name }}">{{ DataHelpers::toTitleCase($name) }}</h4> -->
					<h4 id="value-list-{{ $name }}">{{ DataHelpers::toTitleCase( str_replace('.', ' ', $name)) }}</h4>
					<ul class="values-list">
					@foreach($items as $item)
						<li><code>{{ $item }}</code></li>
					@endforeach
					</ul>
				@endif

			@endforeach

		</div>

	</div>



</div>
