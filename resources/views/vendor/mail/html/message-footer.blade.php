@props(['groupEmail', 'groupPhone'])

<tr>
    <td class="content-footer">
        <p class="content-footer-text">{{ $groupEmail }} @isset($groupPhone) • {{ $groupPhone }} @endisset</p>
    </td>
</tr>
