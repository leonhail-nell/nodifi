
<div style="font-family: Helvetica,Arial,sans-serif; color: black; background: #f6f8fb; padding: 30px; font-size:15px;">
	
	<div style="border-radius: 16px; background: #fff; padding: 40px;">
	
		{{-- <img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.png') }}" style="width:200px; margin-bottom: 26px;"> --}}
		
		<div>
			<p> Application URL: {{ $body['url'] }}</p>
			<p> Application Id: {{ $body['application-id'] }}</p>
			<p> API Endpoint: {{ $body['api-endpoint'] }}</p>
			<p> Error: {{ $body['error-message'] }}</p>
			<p> Request Payload: </p>
		    {{ $body['request-payload'] }}
		</div>
	
	</div>
	
</div>

