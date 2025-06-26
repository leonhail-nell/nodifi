<x-themed-message
    :primaryColour="$primaryColour"
    :logo="$logo"
    :accentColour="$accentColour"
>
# Bank Statement Request

Hi {{ $name }},

As part of the application process we need to collect bank statements as supporting documents in order to assess your loan application and gain a full picture of your recent finances.

Using the link below you will be able to access our secure portal to login to your bank accounts so a digital copy of your statements can be sent to us.

This link is valid for {{ \App\Models\Application\BankStatementRequest::DEFAULT_EXPIRATION_DAYS }} days, after this time please reach out to get a new link sent.

<x-themed-message.button align="left" :$url>
Bank Statement Access
</x-themed-message.button>

This service is provided in partnership with Illion Open Banking solutions at no cost to you.

Your login credentials are never stored, and are securely discarded once they have been encrypted and passed to the bank. All data through the service is encrypted with 256-bit encryption and secured by 2048-bit keys.

@if ($brokerName)
{{ $brokerName }}<br />
@endif
@if ($brokerEmail)
{{ $brokerEmail }}<br />
@endif
@if ($brokerPhone)
{{ $brokerPhone }}
@endif
</x-themed-message>
