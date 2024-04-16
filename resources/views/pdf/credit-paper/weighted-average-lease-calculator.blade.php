<section class="weighted-average-lease-calculator page-break">
    
    <div class="section-header section-header-tool">
        <h2>Weighted Average Lease Calculator</h2>
        <p>{$Name}</p>
    </div>

    <div class="mb-4">
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ultricies felis a mattis consectetur. Sed hendrerit, enim et facilisis dignissim, nunc dolor tempor dolor, quis mollis ante quam eget nunc. Donec velit neque, vulputate eu libero ut, tincidunt suscipit arcu.</p>
    </div>

    <table class="table">
        <thead>
            <th style="width: 170px;">Lease</th>
            <th class="text-right" style="width: 70px;">Lettable Area</th>
            <th class="text-right" style="width: 45px;">Area %</th>
            <th class="text-right" style="width: 70px;">Annual Rent</th>
            <th class="text-right" style="width: 45px;">Rent %</th>
            <th class="text-right" style="width: 120px;" colspan="2">Remaining Lease Term</th>
        </thead>
        <tbody>
            <?php for($i=1; $i<=3; $i++): ?>
            <tr>
                <td>123 King William Street</td>
                <td class="text-right">1,000 m<sup>2</sup></td>
                <td class="text-right">100.0 %</td>
                <td class="text-right">$ 40,000</td>
                <td class="text-right">100.0 %</td>
                <td class="text-right" style="width: 55px">12 years</td>
                <td class="text-right small text-muted" style="width: 65px">(144 months)</td>
            </tr>
            <?php endfor; ?>
        </tbody>
    </table><!-- /.table -->

    <h3 class="h3">Model Results</h3>

    <div class="row">
        <div class="col-6">
            <p><strong>Weighted Average Lease Expiry</strong></p>

            <ul class="key-value-list">
                <li>
                    By Rent
                    <span class="value">1.34 years</span>
                </li>
                <li>
                    By Area
                    <span class="value">1.34 years</span>
                </li>
            </ul><!-- /.key-value-list -->
        </div>
    </div><!-- /.row -->

</section><!-- /.tool-bas-profit-calculator -->
