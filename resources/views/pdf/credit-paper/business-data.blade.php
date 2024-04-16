<section class="business-data">

    <div class="section-header">
        <p>Details</p>
        <h1>Business Details</h1>
    </div>

    <h2>Wine Brothers</h2>

    <p>
        <strong>Partnership</strong><br />
        <span class="text-muted">ABN: 12 345 678 901 &nbsp; ACN: 12 345 678 901</span>

    <dl class="row">
        <div class="col-12 mb-3">
            <dt>Industry</dt>
            <dd>Wine Manufacturing 12140</dd>
        </div>
        <div class="col-12 mb-3">
            <dt>Primary Business Location</dt>
            <dd>123 Main Street, Barossa Valley 5131</dd>
        </div>
        <div class="col-3 mb-3">
            <dt>ABN Registration Date</dt>
            <dd>01/01/2024</dd>
        </div>
        <div class="col-3 mb-3">
            <dt>GST Registration Date</dt>
            <dd>01/01/2024</dd>
        </div>
        <div class="col-6 mb-3">
            <dt>Website</dt>
            <dd>https://wine-brothers.au</dd>
        </div>
        <div class="col-12 mb-3">
            <dt>Business Notes</dt>
            <dd>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut rutrum pharetra elit sed euismod. Ut elit dui, hendrerit ut justo sit amet, ullamcorper placerat lorem. Vivamus eget elit turpis. Ut sed sollicitudin nisl. Nulla molestie libero nec laoreet faucibus.</p>
                <p>Sed commodo quis magna eu gravida. Nulla nibh leo, pharetra in congue posuere, vestibulum non tortor. Pellentesque porta, eros id bibendum sagittis, erat odio accumsan felis.</p>
            </dd>
        </div>
    </dl><!-- /.row -->
    
    <p class="h3">Key Contacts</p>
    <table class="table">
        <tr>
            <th>Name</th>
            <th>Mobile</th>
            <th>Email</th>
        </tr>
        <tr>
            <td>Jason Thompson</td>
            <td>0400 123 456</td>
            <td>jason.thompson@wine-brothers.au</td>
        </tr>
        <tr>
            <td>Sally Riddler</td>
            <td>0400 654 321</td>
            <td>sally.riddler@wine-brothers.au</td>
        </tr>
    </table><!-- /.table -->

    <p class="h2">Financial Scorecard</p>

    @include ('pdf.credit-paper.financial-scorecard')
    
    @include ('pdf.credit-paper.annualised-data-comments')

    @include ('pdf.credit-paper.financial-analysis')

</section><!-- /.business-data -->
