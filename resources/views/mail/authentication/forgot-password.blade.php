@props(['color', 'name', 'logo', 'url', 'groupEmail', 'groupPhone'])

<x-mail::message :$color :$logo :$groupEmail :$groupPhone>
# Reset Account Password

Hi {{ $name }},

You are receiving this email as we received a password reset request for your Nodifi account.

You can use the link below to set your new password. This link is valid for 48 hours.

<x-mail::button :$url :$color align="left">
Reset Password
</x-mail::button>

If you did not request your password to be reset you can ignore this email and your password will not be changed.
</x-mail::message>
