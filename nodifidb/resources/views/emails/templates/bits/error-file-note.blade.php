
<div style="font-family: Helvetica,Arial,sans-serif; color: black; background: #f6f8fb; padding: 30px; font-size:15px;">
	
	<div style="border-radius: 16px; background: #fff; padding: 40px;">
	
		<img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.png') }}" style="width:200px; margin-bottom: 26px;">
		
		<div>
			<p> Application Id: {{ $body['application-id'] }}</p>
			<p> Salesforce Lead ID: {{ $body['sf-lead-id'] }}</p>
			<p> Error: Exceed Maximum Character.</p>
			<br>
			<p> File Note Body: </p>
		    {!! $body['file-note-body'] !!}
		</div>
	
	</div>
	
</div>

