@props(['color', 'name', 'logo', 'url', 'groupName', 'groupEmail', 'groupPhone'])

<x-mail::message :$color :$logo :$groupEmail :$groupPhone>
# Account Created

Hi {{ $name }},

You are receiving this email as a user account under {{ $groupName }} has been created for this email address.

Please use the link below to complete your account setup. Please note this link expires in 48 hours.

<x-mail::button :$url :$color align="left">
Complete Setup
</x-mail::button>

</x-mail::message>
