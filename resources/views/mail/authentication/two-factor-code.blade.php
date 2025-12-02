<x-themed-message
    :primaryColour="$primaryColour"
    :logo="$logo"
    :accentColour="$accentColour"
>
# Verification Code

The code to verify your login is:

<br />

<span style="font-size:35px;font-weight:600;">{{$code}}</span>

<br />

This code will expire in 5 minutes.

<x-slot:message-footer>
If you did not request this verification code, your account may be compromised. Please secure your account by changing your password and notifying us immediately.

Please note; our team will never ask for a copy of this code.
</x-slot:message-footer>
</x-themed-message>
