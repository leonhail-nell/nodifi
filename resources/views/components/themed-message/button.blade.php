@props([
    'url',
    'align' => 'center'
])

@aware([
    'primaryColour',
])

<table class="action" align="{{ $align }}" width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
        <td align="{{ $align }}">
            <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
                <tr>
                    <td align="{{ $align }}">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation">
                            <tr>
                                <td>
                                    <a
                                        href="{{ $url }}"
                                        class="button button-{{ $primaryColour }}"
                                        @style([
                                            'background-color: ' . $primaryColour,
                                            'border-bottom: 8px solid ' . $primaryColour,
                                            'border-left: 18px solid ' . $primaryColour,
                                            'border-right: 18px solid ' . $primaryColour,
                                            'border-top: 8px solid ' . $primaryColour,
                                        ])
                                        target="_blank"
                                        rel="noopener"
                                    >
                                        {{ $slot }}
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
