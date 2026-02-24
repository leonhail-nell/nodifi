<x-themed-message
    :primaryColour="$primaryColour"
    :logo="$logo"
    :accentColour="$accentColour"
>

# Deal Assigned

A new deal has been assigned to you.

<x-themed-message.table :display-header-border="false">
|                 |                   |
| ---             | ---               |
| **Name**        | {{ $name }}       |
| **Email**       | {{ $email }}      |
| **Phone**       | {{ $phone }}      |
| **Loan Amount** | {{ $loanAmount }} |
| **State**       | {{ $state }}      |
| **Received**    | {{ $received->format('d/m/Y') }} at {{ $received->format('g:ia') }} |
| **Assigned**    | {{ $assigned->format('d/m/Y') }} at {{ $assigned->format('g:ia') }} |
</x-themed-message.table>

<x-themed-message.button :$url align="left">
    View Deal
</x-themed-message.button>

</x-themed-message>
