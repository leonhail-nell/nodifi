<table style="width: 100%; padding-left: 38px; padding-right: 38px;">
    <tbody>
        <tr>
            <td style="text-align: left;">
              <img src="{{ url('assets/lender/img/equifax.svg') }}" width="160">
            </td>
            <td style="text-align: right;">
            <p class="page-count" style="font-size: 9px; line-height: 14px; margin: 0; font-family: 'Segoe UI', Roboto, 'Helvetica Neue', 'Noto Sans', 'Liberation Sans', Arial, sans-serif;">Page @pageNumber of @totalPages</p>
            <p class="meta" style="font-size: 9px; line-height: 14px; margin: 0; font-family: 'Segoe UI', Roboto, 'Helvetica Neue', 'Noto Sans', 'Liberation Sans', Arial, sans-serif;">{{ $documentName }} | {{ $footerDate ?? date('d/m/Y') }}</p>
            </td>
        </tr>
    </tbody>
</table>