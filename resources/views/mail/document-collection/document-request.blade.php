<x-themed-message
    :primaryColour="$primaryColour"
    :logo="$logo"
    :accentColour="$accentColour"
>
# Document Request

@if ($name)
Hi {{ $name }},
@else
Hi,
@endif

To proceed with your application, we require you to upload the necessary supporting documents. Please use the secure link below to access our document upload portal:

<x-themed-message.button align="left" :$url>
    Upload Documents
</x-themed-message.button>

If you have any questions or experience any difficulties uploading your document, please do not hesitate to get in contact or reply to this email.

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
