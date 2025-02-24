<h3>Share Structure</h3>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Class</div>
        <div class="one-line">{{ $shareStructure->class ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Shares Issued</div>
        <div class="one-line">{{ $shareStructure->shares ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Total Amount Paid</div>
        <div class="one-line">{{ $shareStructure->totalAmountPaid ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Total Amount Due</div>
        <div class="one-line">{{ $shareStructure->totalAmountDue ?: '-' }}</div>
    </div>
</div>
