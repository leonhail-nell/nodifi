<h1>Credit Data</h1>
<div class="row">
    <div class="col-12">
    <table>
      <tr>
          <td  style="width: 40px;">
              @if($adversePresent)
              <img src="{{  url('assets/pdf/close.png') }}" width="24">
              @else
              <img src="{{  url('assets/pdf/check.png') }}" width="24">
              @endif
          </td>
          <td>
              @if($adversePresent)
                <div class="strong one-line">Adverse information present on Equifax File.</div>
              @else
                <div class="strong one-line">No adverse information present on Equifax File.</div>
              @endif
            <div class="one-line">Adverse information recorded on the Equifax file includes defaults, mercantile enquiries, judgements, writs, external administration and petitions.</div>
          </td>
      </tr>
    </table>
    </div>
</div> 