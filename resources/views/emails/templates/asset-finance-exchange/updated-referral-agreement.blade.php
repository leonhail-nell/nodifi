@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img style="width:200px;" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.svg">

<div style="margin-top: 12px; margin-bottom: 12px;">
    <h3 style="
        font-size: 24px;
        font-weight: 600;
        line-height: 28px;
        font-style: normal;">
        Referral Agreement Updated
    </h3>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        Hi {{ $requestedByName }}
    </p>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        This email is being sent to inform <strong>{{ $referralHubName }}</strong> has sent you an updated referral agreement.
    </p>

    @if($forMlp)
        <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
            This is in relation to the change LMG Asset communicated this week via email.
        </p>
    @endif

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        Your existing agreement is no longer active and you will be unable to submit new referrals to {{ $referralHubName }} until the new agreement has been approved.
    </p>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
         All existing referrals will continue to be processed under the active agreement when they were submitted.
    </p>

    @if($forMlp)
        <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
            For any questions, please reach out to Jordan Mutton - <a href="mailto:jordan.mutton@lmg.broker">jordan.mutton@lmg.broker</a>
        </p>
    @endif
</div>

@include(
    'emails.templates.asset-finance-exchange.components.button', [
        'url' =>  $urlRedirect, 
        'label' => $buttonLabel
])
@endsection
