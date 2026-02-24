@props([
    'displayHeaderBorder' => true
])

<div
    class="table"
    @style([
        '--table-th-border-bottom: unset' => !$displayHeaderBorder,
    ])
>
    {{ Illuminate\Mail\Markdown::parse($slot) }}
</div>
