<section class="proposed-facilities avoid-break">
    
    <div class="section-header">
        <p>Lending</p>
        <h1>Proposed Facilities</h1>
    </div>

    <p>Consectetur adipiscing elit. In sed accumsan quam, nec porta turpis. Aenean in diam quam. Nullam convallis sem vel posuere mattis. Fusce iaculis justo lacus, ac tincidunt magna faucibus sed.</p>

    <?php for($i=1; $i<=2; $i++): ?>
    <p class="h2">Borrowing Entity <?php echo $i; ?></p>

    <table class="table table-sm">
        <tr>
            <th style="width: 6%">Facility</th>
            <th style="width: 13%">Product</th>
            <th style="width: 13%">Lender</th>
            <th style="width: 14%" class="text-right">Existing Loan</th>
            <th style="width: 14%" class="text-right">Existing Repayment</th>
            <th style="width: 14%" class="text-right">Proposed Loan</th>
            <th style="width: 14%" class="text-right">Proposed Repayment</th>
            <th style="width: 12%">Secured By</th>
        </tr>
        <tr>
            <td>F1</td>
            <td>Overdraft</td>
            <td>ANZ</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td>S1, S2, S3, S4</td>
        </tr>
        <tr>
            <td>F2</td>
            <td>Commercial Term loan</td>
            <td>ANZ</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td>S1, S2, S3, S4</td>
        </tr>
        <tr>
            <td>F3</td>
            <td>Other</td>
            <td>ANZ</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td class="text-right">$ 100,000,000,000</td>
            <td>S1, S2, S3, S4</td>
        </tr>
    </table><!-- /.table -->

    <p class="h3">Securities</p>

    <table class="table">
        <tr>
            <td>S1</td>
            <td>GSA over Wine Brothers</td>
        </tr>
        <tr>
            <td>S2</td>
            <td>Directors Guarantees from Sally Riddler</td>
        </tr>
        <tr>
            <td>S3</td>
            <td>Corporate Guarantee from Wine Co secured by first registered mortgage over the commercial property at 123 King William Road Adelaide 5000</td>
        </tr>
        <tr>
            <td>S4</td>
            <td>PPSR over the specific assets being purchased</td>
        </tr>
    </table>

    <?php endfor; ?>

    <p class="h2">Debt Servicing Exercise</p>

    <p class="h3">Existing Servicing Ratios</p>

    <table class="table">
        <tr>
            <th>&nbsp;</th>
            <th class="text-right" style="width: 100px">2021</th>
            <th class="text-right" style="width: 100px">2022</th>
            <th class="text-right" style="width: 100px">2023</th>
            <th class="text-right" style="width: 100px">2024</th>
        </tr>
        <tr>
            <td>Debt to EBITDAO</td>
            <td class="text-right">1.10</td>
            <td class="text-right">1.52</td>
            <td class="text-right">1.48</td>
            <td class="text-right">1.48</td>
        </tr>
        <tr>
            <td>Debt Service Cover ("DSC")</td>
            <td class="text-right">11.45</td>
            <td class="text-right">10.45</td>
            <td class="text-right">15.28</td>
            <td class="text-right">15.28</td>
        </tr>
        <tr>
            <td>Interest Cover ("ICR")</td>
            <td class="text-right">24.12</td>
            <td class="text-right">21.65</td>
            <td class="text-right">24.56</td>
            <td class="text-right">24.56</td>
        </tr>
    </table>

    <p class="h3">Existing Servicing Ratios</p>

    <table class="table">
        <tr>
            <th>Borrowing Entity A</th>
            <th class="text-right" style="width: 100px">2021</th>
            <th class="text-right" style="width: 100px">2022</th>
            <th class="text-right" style="width: 100px">2023</th>
            <th class="text-right" style="width: 100px">2024</th>
        </tr>
        <tr>
            <td>Net Profit Before Tax</td>
            <td class="text-right">$ 2,744,798</td>
            <td class="text-right">$ 2,403,967</td>
            <td class="text-right">$ 3,794,905</td>
            <td class="text-right">$ 3,794,905</td>
        </tr>
        <tr>
            <td>Depreciation</td>
            <td class="text-right">$ 367,546</td>
            <td class="text-right">$ 356,483</td>
            <td class="text-right">$ 320,097</td>
            <td class="text-right">$ 320,097</td>
        </tr>
        <tr>
            <td>Interest</td>
            <td class="text-right">$ 127,385</td>
            <td class="text-right">$ 128,491</td>
            <td class="text-right">$ 173,782</td>
            <td class="text-right">$ 173,782</td>
        </tr>
        <tr>
            <td>Owner's Salary Adjustment</td>
            <td class="text-right">$ 300,000</td>
            <td class="text-right">$ 370,000</td>
            <td class="text-right">$ 300,000</td>
            <td class="text-right">$ 300,000</td>
        </tr>
        <tr>
            <td>Total Available for Servicing</td>
            <td class="text-right">$ 3,539,729</td>
            <td class="text-right">$ 3,258,941</td>
            <td class="text-right">$ 4,588,784</td>
            <td class="text-right">$ 4,588,784</td>
        </tr>
    </table>

    <p class="h3">Less Commitments</p>

    <table class="table">
        <tr>
            <th>Borrowing Entity A</th>
            <th class="text-right" style="width: 100px">2021</th>
            <th class="text-right" style="width: 100px">2022</th>
            <th class="text-right" style="width: 100px">2023</th>
            <th class="text-right" style="width: 100px">2024</th>
        </tr>
        <tr>
            <td>Overdraft</td>
            <td class="text-right">$ 50,004</td>
            <td class="text-right">$ 50,004</td>
            <td class="text-right">$ 50,004</td>
            <td class="text-right">$ 50,004</td>
        </tr>
        <tr>
            <td>Commercial Term Loan</td>
            <td class="text-right">$ 180,000</td>
            <td class="text-right">$ 180,000</td>
            <td class="text-right">$ 180,000</td>
            <td class="text-right">$ 180,000</td>
        </tr>
        <tr>
            <td>Other</td>
            <td class="text-right">$ 438,252</td>
            <td class="text-right">$ 438,252</td>
            <td class="text-right">$ 438,252</td>
            <td class="text-right">$ 438,252</td>
        </tr>

        <tr>
            <th colspan="5">Borrowing Entity B</th>
        </tr>
        <tr>
            <td>Overdraft</td>
            <td class="text-right">$ 50,004</td>
            <td class="text-right">$ 50,004</td>
            <td class="text-right">$ 50,004</td>
            <td class="text-right">$ 50,004</td>
        </tr>
        <tr>
            <td>Commercial Term Loan</td>
            <td class="text-right">$ 180,000</td>
            <td class="text-right">$ 180,000</td>
            <td class="text-right">$ 180,000</td>
            <td class="text-right">$ 180,000</td>
        </tr>
        <tr>
            <td>Other</td>
            <td class="text-right">$ 438,252</td>
            <td class="text-right">$ 438,252</td>
            <td class="text-right">$ 438,252</td>
            <td class="text-right">$ 438,252</td>
        </tr>

        <tr>
            <td class="strong">Total Commitments</td>
            <td class="text-right">$ 1,207,728</td>
            <td class="text-right">$ 1,207,728</td>
            <td class="text-right">$ 1,207,728</td>
            <td class="text-right">$ 1,207,728</td>
        </tr>

        <tr>
            <td>Surplus/(Deficit)</td>
            <td class="text-right">$ 2,332,001</td>
            <td class="text-right">$ 2,051,213</td>
            <td class="text-right">$ 3,381,056</td>
            <td class="text-right">$ 3,381,056</td>
        </tr>
    </table>

    <p class="h3">Proposed Servicing Ratios</p>

    <table class="table">
        <tr>
            <th>&nbsp;</th>
            <th class="text-right" style="width: 100px">2021</th>
            <th class="text-right" style="width: 100px">2022</th>
            <th class="text-right" style="width: 100px">2023</th>
            <th class="text-right" style="width: 100px">2024</th>
        </tr>
        <tr>
            <td>Debt to EBITDAO</td>
            <td class="text-right">2.33</td>
            <td class="text-right">2.55</td>
            <td class="text-right">1.74</td>
            <td class="text-right">1.74</td>
        </tr>
        <tr>
            <td>Debt Service Cover ("DSC")</td>
            <td class="text-right">2.85</td>
            <td class="text-right">2.60</td>
            <td class="text-right">3.80</td>
            <td class="text-right">3.80</td>
        </tr>
        <tr>
            <td>Interest Cover ("ICR")</td>
            <td class="text-right">8.89</td>
            <td class="text-right">8.20</td>
            <td class="text-right">11.52</td>
            <td class="text-right">11.52</td>
        </tr>
    </table>

    <p class="h2">Commentary</p>

    <div class="mb-4 avoid-break">
        <p class="h3">Security Comments</p>
        @include('pdf.credit-paper.wysiwyg')
    </div>

    <div class="mb-4 avoid-break">
        <p class="h3">Credit Conditions Proposed</p>
        @include('pdf.credit-paper.wysiwyg')
    </div>

    <div class="mb-4 avoid-break">
        <p class="h3">Pricing Proposed</p>
        @include('pdf.credit-paper.wysiwyg')
    </div>
    
    <div class="mb-4 avoid-break">
        <p class="h3">Recommendation</p>
        @include('pdf.credit-paper.wysiwyg')
    </div>

</section><!-- /.proposed-facilities -->
