<x-themed-message
    :primaryColour="$primaryColour"
    :logo="$logo"
    :accentColour="$accentColour"
>
# Account Created

Hi {{ $name }},

You are receiving this email as a user account under {{ $introducerGroupName }} has been created for this email address.

Please use the link below to complete your account setup. Please note this link expires in 48 hours.

<x-themed-message.button :$url align="left">
Complete Setup
</x-themed-message.button>

<a href="{{ $url }}" class="text-secondary">{{ $url }}</a>

<x-slot:message-footer>
{{ $messageFooter }}
</x-slot:message-footer>
</x-themed-message>

