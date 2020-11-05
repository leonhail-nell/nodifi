<h4>Examples</h4>

@foreach ($data['examples'] as $example)

<div class="example" id="{{ $example['id'] }}">
	<h6><span class="example-method">{{ $example['method'] }}</span> <code>{{ $example['endpoint'] }}</code></span></h6>
	<p>
		
	Request body:
		
	@if($example['request'])
	
	<pre>
		<code>
{{ $example['request'] }}
		</code>
	</pre>
	
	@else
	N/A
	@endif
	</p>
	<p>Response status: <code>{{ $example['status'] }}</code></p>
	<p>Response body:
		
	@if($example['response'])
			
	<pre>
		<code>
{{ $example['response'] }}
		</code>
	</pre>
	
	@else
	N/A
	@endif
	</p>
	
</div>

@endforeach