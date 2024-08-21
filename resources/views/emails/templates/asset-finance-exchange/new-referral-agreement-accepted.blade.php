@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img class="image" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.png">

<div class="box">
    <h3>New Referral Agreement</h3>

    <p>Hi {{ $firstName }}.</p> 

    <p>A new referral agreement with {{ $groupName }} has been created. You can view the details of the agreement within Nodifi CRM.</p>
</div>
@endsection
