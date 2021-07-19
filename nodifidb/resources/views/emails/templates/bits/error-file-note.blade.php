
<div style="font-family: Helvetica,Arial,sans-serif; color: black; background: #f6f8fb; padding: 30px; font-size:15px;">
	
	<div style="border-radius: 16px; background: #fff; padding: 40px;">
	
		<img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.png') }}" style="width:200px; margin-bottom: 26px;">
	                                              
		<h1 style="margin-bottom: 30px;">Error File Note </h1>
		<p>Application {{ $body['application-id'] }} with Lead {{ $body['lead-id'] }} has exceeded the maximum character.</p>
		<div>
			<h3> Salesforce Lead ID: {{ $body['sf-lead-id'] }}</h3>
			<h3> File Note Body: </h3>
		    {!! $body['file-note-body'] !!}
		</div>
	
	</div>
	
</div>

