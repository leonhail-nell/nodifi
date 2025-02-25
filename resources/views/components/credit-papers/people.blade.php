<section id="toc-people" class="people-details">
    <div class="section-header mb-0">
        <p>Details</p>
        <h1>People</h2>
    </div>

    @foreach($peopleDetails as $details)
        @php
            $person = $people->find($details->id);
        @endphp

        @continue(blank($person))

        @continue(! $details->shouldDisplayPerson())

        <div class="row">
            <div class="col-12">
                <h2 class="mt-4 mb-2">{{ $person->display_name ?: '-' }}</h1>
            </div>
        </div>

        <x-applications.person-details
            :person="$person"
            :personal-details="$details->personalDetails"
            :id-information="$details->idInformation"
            :credit-information="$details->creditInformation"
            :address-history="$details->addressHistory"
            :assets-and-liabilities="$details->assetsAndLiabilities"
            :incomes="$details->incomes"
            :general-expenses="$details->generalExpenses"
        />
    @endforeach
</section><!-- /.people-details -->
