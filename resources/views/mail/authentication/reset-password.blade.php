<x-themed-message
    :primaryColour="$primaryColour"
    :logo="$logo"
    :accentColour="$accentColour"
>
# Reset Account Password

Hi {{ $name }},

You are receiving this email as we received a password reset request for your {{ $groupName }} account.

You can use the link below to set your new password. This link is valid for 48 hours.

<x-themed-message.button :$url align="left">
Reset Password
</x-themed-message.button>

If you did not request your password to be reset you can ignore this email and your password will not be changed.

<x-slot:message-footer>
{{ $messageFooter }}
</x-slot:message-footer>
</x-themed-message>
