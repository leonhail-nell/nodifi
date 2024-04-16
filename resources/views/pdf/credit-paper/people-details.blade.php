<section class="people-details">

    <div class="section-header">
        <p>Details</p>
        <h2 class="h1">People</h2>
    </div>

    <?php for($i=1; $i<=2; $i++): ?>
    
    <div class="avoid-break">
        <?php if($i==1){
            echo '<p class="h3">Jason Thompson</p>';
        } else {
            echo '<p class="h3">Sally Riddler</p>';
        } ?>

        <dl class="row mb-4">
            <dt class="col-3 mb-2">Email</dt>
            <dd class="col-9 mb-2">jason.thompson@wine-brothers.au</dd>

            <div class="clear"></div>

            <dt class="col-3 mb-2">Mobile Number</dt>
            <dd class="col-3 mb-2">0400 000 000</dd>

            <dt class="col-3 mb-2">Other Phone</dt>
            <dd class="col-3 mb-2">08 8000 8000</dd>

            <div class="clear"></div>

            <dt class="col-3 mb-2">DOB</dt>
            <dd class="col-3 mb-2">1<sup>st</sup> January 2000</dd>

            <dt class="col-3 mb-2">Age of Dependants</dt>
            <dd class="col-3 mb-2">1,4</dd>

            <div class="clear"></div>
            
            <dt class="col-3 mb-2">Gender</dt>
            <dd class="col-3 mb-2">Male</dd>

            <dt class="col-3 mb-2">Primary Citizenship</dt>
            <dd class="col-3 mb-2">Australia</dd>

            <div class="clear"></div>

            <dt class="col-3 mb-2">Marital Status</dt>
            <dd class="col-3 mb-2">Single</dd>

            <dt class="col-3 mb-2">Secondary Citizenship</dt>
            <dd class="col-3 mb-2">-</dd>

            <div class="clear"></div>

            <dt class="col-3 mb-2">Visa</dt>
            <dd class="col-3 mb-2">010</dd>

            <dt class="col-3 mb-2">Visa Expiry Date</dt>
            <dd class="col-3 mb-2">01/01/2025</dd>
        </dl><!-- /.row -->

        
        <p class="h3">ID Information</p>

        <div class="mb-3 avoid-break">
            <p class="h4">Drivers Licence</p>

            <dl class="row">
                <dt class="col-3 mb-2">Licence Number</dt>
                <dd class="col-3 mb-2">123456789</dd>

                <dt class="col-3 mb-2">Expiry Date</dt>
                <dd class="col-3 mb-2">01/01/2024</dd>

                <dt class="col-3 mb-2">Issuing State</dt>
                <dd class="col-3 mb-2">South Australia</dd>

                <dt class="col-3 mb-2">Card Number</dt>
                <dd class="col-3 mb-2">C123456</dd>
            </dl><!-- /.row -->
        </div><!-- /.mb-4 -->

        <div class="mb-3 avoid-break">
            <p class="h4">Medicare</p>

            <dl class="row">
                <dt class="col-3 mb-2">Medicare Number</dt>
                <dd class="col-3 mb-2">123456789</dd>

                <dt class="col-3 mb-2">Position on Card</dt>
                <dd class="col-3 mb-2">1</dd>

                <dt class="col-3 mb-2">Expiry Date</dt>
                <dd class="col-3 mb-2">01/01/2025</dd>

                <dt class="col-3 mb-2">Colour of Card</dt>
                <dd class="col-3 mb-2">Green</dd>
            </dl><!-- /.row -->
        </div><!-- /.mb-4 -->

        <div class="mb-3 avoid-break">
            <p class="h4">Passport</p>

            <dl class="row">
                <dt class="col-3 mb-2">Passport Number</dt>
                <dd class="col-3 mb-2">123456789</dd>

                <dt class="col-3 mb-2">Country of Issue</dt>
                <dd class="col-3 mb-2">Australia</dd>

                <dt class="col-3 mb-2">Issue Date</dt>
                <dd class="col-3 mb-2">01/01/2024</dd>

                <dt class="col-3 mb-2">Expiry Date</dt>
                <dd class="col-3 mb-2">01/01/2024</dd>
            </dl><!-- /.row -->
        </div><!-- /.avoid-break -->

        <div class="mb-3 avoid-break">
            <p class="h4">Proof of Age Card</p>

            <dl class="row">
                <dt class="col-3 mb-2">Card Number</dt>
                <dd class="col-3 mb-2">123456789</dd>

                <dt class="col-3 mb-2">Issuing State</dt>
                <dd class="col-3 mb-2">South Australia</dd>
            </dl><!-- /.row -->
        </div>

        <p class="h3">Credit Information</p>

        <div class="mb-3">
            <dl class="row">
                <dt class="col-3 mb-2">Comprehensive Score</dt>
                <dd class="col-3 mb-2">800</dd>

                <dt class="col-3 mb-2">One Score</dt>
                <dd class="col-3 mb-2">800</dd>

                <dt class="col-3 mb-2">Negative Data Score</dt>
                <dd class="col-3 mb-2">800</dd>

                <dt class="col-3 mb-2">Veda 1.1 Score</dt>
                <dd class="col-3 mb-2">800</dd>

                <dt class="col-3 mb-2">Credit Defaults</dt>
                <dd class="col-3 mb-2">None</dd>
                
                <dt class="col-3 mb-2">Previously Bankrupt</dt>
                <dd class="col-3 mb-2">Yes - Part 9</dd>
                
                <dt class="col-3 mb-2">Bankruptcy Declared Date</dt>
                <dd class="col-3 mb-2">01/01/2024</dd>
                
                <dt class="col-3 mb-2">Bankruptcy Discharged Date</dt>
                <dd class="col-3 mb-2">01/01/2025</dd>
            </dl><!-- /.row -->
        </div>

        <div class="mb-3">
            <p class="h3">Address History</p>

            <table class="table">
                <tr>
                    <th style="width:25%">Type</th>
                    <th style="width:53%">Address</th>
                    <th style="width:22%">Dates</th>
                </tr>
                <tr>
                    <td>Postal Address</td>
                    <td>123 Street Name, Suburb, South Australia 5000</td>
                    <td>Current</td>
                </tr>
                <tr>
                    <td>Current Address</td>
                    <td>123 Street Name, Suburb, South Australia 5000</td>
                    <td>01/01/2020 - Current</td>
                </tr>
                <tr>
                    <td>Postal Address</td>
                    <td>123 Street Name, Suburb, South Australia 5000</td>
                    <td>01/01/2016 - 31/12/2019</td>
                </tr>
            </table>
            <?php endfor; ?>
        </div>
    
    </div>

</section><!-- /.people-details -->
