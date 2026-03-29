<!-- START security -->
<div class="row avoid-break security">
    <div class="col-12">
        <div class="strong">{{ $title }}</div>

        @if ($isRealEstate)
            <div class="row">
                <div class="col-2 mt-1">
                    <div class="small text-muted one-line">GST</div>
                    <div class="one-line">{{ $gst }}</div>
                </div>

                <div class="col-2 mt-1">
                    <div class="small text-muted one-line">Stamp Duty</div>
                    <div class="one-line">{{ $stampDuty }}</div>
                </div>
            </div>

            <div class="small strong mt-1">Valuation</div>

            <div class="row">
                <div class="col-2 mt-1">
                    <div class="small text-muted one-line">Valuer Name</div>
                    <div class="one-line">{{ $valuerName }}</div>
                </div>

                <div class="col-2 mt-1">
                    <div class="small text-muted one-line">Valuation Method</div>
                    <div class="one-line">{{ $valuationMethod }}</div>
                </div>

                <div class="col-2 mt-1">
                    <div class="small text-muted one-line">Valuation Amount</div>
                    <div class="one-line">{{ $valuationAmount }}</div>
                </div>

                <div class="col-2 mt-1">
                    <div class="small text-muted one-line">LVR</div>
                    <div class="one-line">{{ $lvr }}</div>
                </div>

                <div class="col-2 mt-1">
                    <div class="small text-muted one-line">Date</div>
                    <div class="one-line">{{ $valuationDate }}</div>
                </div>
            </div>
        @else
            @if ($vendorFound)
                <div class="small strong mt-1">Vendor Details</div>

                <div class="row mt-1">
                    <div class="col-2">
                        <div class="small text-muted one-line">Dealership Name</div>
                        <div class="one-line">{{ $dealershipName }}</div>
                    </div>

                    <div class="col-2">
                        <div class="small text-muted one-line">Contact Name</div>
                        <div class="one-line">{{ $contactName }}</div>
                    </div>

                    <div class="col-2">
                        <div class="small text-muted one-line">Number</div>
                        <div class="one-line">{{ $number }}</div>
                    </div>

                    <div class="col-6">
                        <div class="small text-muted one-line">Email</div>
                        <div class="one-line">{{ $email }}</div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="small text-muted one-line">Address</div>
                        <div class="one-line">{{ $address }}</div>
                    </div>
                </div>
            @endif

            <div class="small strong mt-1">Additional Information</div>

            @if ($purchase->hasKind(\App\Nodifi\Enum\Kinds\Purchase::motorVehicle()))
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">VIN</div>
                        <div class="one-line">{{ $vin }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Engine Number</div>
                        <div class="one-line">{{ $engineNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration Number</div>
                        <div class="one-line">{{ $registrationNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration State</div>
                        <div class="one-line">{{ $registrationState }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Compliance Date</div>
                        <div class="one-line">{{ $complianceDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Colour</div>
                        <div class="one-line">{{ $colour }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Body Type</div>
                        <div class="one-line">{{ $bodyType }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Transmission</div>
                        <div class="one-line">{{ $transmission }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Odometer</div>
                        <div class="one-line">{{ $odometer }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Fuel Type</div>
                        <div class="one-line">{{ $fuelType }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">NVIC</div>
                        <div class="one-line">{{ $nvic }}</div>
                    </div>
                </div>
            @elseif ($purchase->hasKind(
                \App\Nodifi\Enum\Kinds\Purchase::boatMoared(),
                \App\Nodifi\Enum\Kinds\Purchase::boatTrailered(),
                \App\Nodifi\Enum\Kinds\Purchase::jetski(),
            ))
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">HIN</div>
                        <div class="one-line">{{ $hin }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Engine Number</div>
                        <div class="one-line">{{ $engineNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration Number</div>
                        <div class="one-line">{{ $registrationNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration State</div>
                        <div class="one-line">{{ $registrationState }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Compliance Date</div>
                        <div class="one-line">{{ $complianceDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Colour</div>
                        <div class="one-line">{{ $colour }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Hours</div>
                        <div class="one-line">{{ $hours }}</div>
                    </div>
                </div>
            @elseif ($purchase->hasKind(
                \App\Nodifi\Enum\Kinds\Purchase::camperTrailer(),
                \App\Nodifi\Enum\Kinds\Purchase::caravan(),
                \App\Nodifi\Enum\Kinds\Purchase::horseFloat(),
                \App\Nodifi\Enum\Kinds\Purchase::lightTrailer(),
            ))
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">VIN</div>
                        <div class="one-line">{{ $vin }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration Number</div>
                        <div class="one-line">{{ $registrationNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration State</div>
                        <div class="one-line">{{ $registrationState }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Compliance Date</div>
                        <div class="one-line">{{ $complianceDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Colour</div>
                        <div class="one-line">{{ $colour }}</div>
                    </div>
                </div>
            @elseif ($purchase->hasKind(
                \App\Nodifi\Enum\Kinds\Purchase::marineEngine(),
            ))
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Compliance Date</div>
                        <div class="one-line">{{ $complianceDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Hours</div>
                        <div class="one-line">{{ $hours }}</div>
                    </div>
                </div>
            @elseif ($purchase->hasKind(
                \App\Nodifi\Enum\Kinds\Purchase::motorBikeRoadRegistered(),
                \App\Nodifi\Enum\Kinds\Purchase::motorHome(),
            ))
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">VIN</div>
                        <div class="one-line">{{ $vin }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Engine Number</div>
                        <div class="one-line">{{ $engineNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration Number</div>
                        <div class="one-line">{{ $registrationNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration State</div>
                        <div class="one-line">{{ $registrationState }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Compliance Date</div>
                        <div class="one-line">{{ $complianceDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Colour</div>
                        <div class="one-line">{{ $colour }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Transmission</div>
                        <div class="one-line">{{ $transmission }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Odometer</div>
                        <div class="one-line">{{ $odometer }}</div>
                    </div>
                </div>
            @elseif ($purchase->hasKind(
                \App\Nodifi\Enum\Kinds\Purchase::trailBikeUnregistered(),
            ))
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Serial Number</div>
                        <div class="one-line">{{ $serialNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Engine Number</div>
                        <div class="one-line">{{ $engineNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Compliance Date</div>
                        <div class="one-line">{{ $complianceDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Colour</div>
                        <div class="one-line">{{ $colour }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Transmission</div>
                        <div class="one-line">{{ $transmission }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Odometer</div>
                        <div class="one-line">{{ $odometer }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Fuel Type</div>
                        <div class="one-line">{{ $fuelType }}</div>
                    </div>
                </div>
            @elseif ($purchase->hasKind(
                \App\Nodifi\Enum\Kinds\Purchase::bus(),
                \App\Nodifi\Enum\Kinds\Purchase::crane(),
                \App\Nodifi\Enum\Kinds\Purchase::rigidTruck45t(),
                \App\Nodifi\Enum\Kinds\Purchase::primeMover(),
                \App\Nodifi\Enum\Kinds\Purchase::trailerTruck(),
            ))
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">VIN</div>
                        <div class="one-line">{{ $vin }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Engine Number</div>
                        <div class="one-line">{{ $engineNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration Number</div>
                        <div class="one-line">{{ $registrationNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration State</div>
                        <div class="one-line">{{ $registrationState }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Compliance Date</div>
                        <div class="one-line">{{ $complianceDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Colour</div>
                        <div class="one-line">{{ $colour }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Transmission</div>
                        <div class="one-line">{{ $transmission }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Odometer</div>
                        <div class="one-line">{{ $odometer }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Fuel Type</div>
                        <div class="one-line">{{ $fuelType }}</div>
                    </div>
                </div>
            @elseif ($purchase->hasKind(
                \App\Nodifi\Enum\Kinds\Purchase::agriculturalMachinery(),
            ))
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">VIN</div>
                        <div class="one-line">{{ $vin }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Engine Number</div>
                        <div class="one-line">{{ $engineNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration Number</div>
                        <div class="one-line">{{ $registrationNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration State</div>
                        <div class="one-line">{{ $registrationState }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Compliance Date</div>
                        <div class="one-line">{{ $complianceDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Colour</div>
                        <div class="one-line">{{ $colour }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Odometer</div>
                        <div class="one-line">{{ $odometer }}</div>
                    </div>
                </div>
            @elseif ($purchase->hasKind(
                \App\Nodifi\Enum\Kinds\Purchase::yellowGoods(),
            ))
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Serial Number</div>
                        <div class="one-line">{{ $serialNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Engine Number</div>
                        <div class="one-line">{{ $engineNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration Number</div>
                        <div class="one-line">{{ $registrationNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Registration State</div>
                        <div class="one-line">{{ $registrationState }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Compliance Date</div>
                        <div class="one-line">{{ $complianceDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Colour</div>
                        <div class="one-line">{{ $colour }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Hours</div>
                        <div class="one-line">{{ $hours }}</div>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Serial Number</div>
                        <div class="one-line">{{ $serialNumber }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Build Date</div>
                        <div class="one-line">{{ $buildDate }}</div>
                    </div>

                    <div class="col-2 mt-1">
                        <div class="small text-muted one-line">Hours</div>
                        <div class="one-line">{{ $hours }}</div>
                    </div>
                </div>
            @endif
        @endif
        <hr class="mt-1" />
    </div>
</div>
<!-- END security -->
