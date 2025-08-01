<x-themed-message
    :primaryColour="$primaryColour"
    :logo="$logo"
    :accentColour="$accentColour"
>
# Welcome

Hi {{ $name }},

You have been invited to contribute to your finance application.

You can use the link below to get started. Please note; this link is valid for 48 hours.

<x-themed-message.button :$url align="left">
  Access Application
</x-themed-message.button>

If you have any questions or experience any difficulties uploading your documents, please do not hesitate to get in contact or reply to this email.

<x-slot:message-footer>
{{ $messageFooter }}
</x-slot:message-footer>
</x-themed-message>

