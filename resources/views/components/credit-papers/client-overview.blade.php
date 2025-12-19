<section id="toc-client-overview" class="client-overview avoid-break">
    <div class="section-header">
        <p>Summary</p>
        <h1 id="toc-2">Client Overview</h1>
    </div>

    @if ($shouldDisplayPrimaryBorrower && $primaryBorrower)
        <p class="h2 mb-0">{{ $primaryBorrower->display_name }}</p>
        <p class="text-muted">Primary Borrower</p>

        <dl class="row">
            @if ($primaryBorrower->anzsic_code)
                <div class="col-12 mb-3">
                    <dt>Industry</dt>
                    <dd>{{ $primaryBorrower->anzsic_code->toDescription() }}</dd>
                </div>
            @endif

            @if ($primaryBorrower->current_address)
                <div class="col-12 mb-3">
                    <dt>Primary Business Location</dt>
                    <dd>{{ $primaryBorrower->current_address->fullAddress() }}</dd>
                </div>
            @endif
        </dl>

        @if ($primaryBorrower->mobile_phone || $primaryBorrower->email)
            <dl class="row">
                @if ($primaryBorrower->mobile_phone)
                    <div class="col-3 mb-3">
                        <dt>Phone Number</dt>
                        <dd>{{ \App\Values\AustralianPhoneNumber::make($primaryBorrower->mobile_phone)->formatted() }}</dd>
                    </div>
                @endif

                @if ($primaryBorrower->email)
                    <div class="col-3 mb-3">
                        <dt>Email</dt>
                        <dd>{{ $primaryBorrower->email }}</dd>
                    </div>
                @endif
            </dl>
        @endif

        <dl class="row">
            @if ($primaryBorrower->website)
                <div class="col-12 mb-3">
                    <dt>Website</dt>
                    <dd><a href="{{ $primaryBorrower->website }}" target="_blank">{{ $primaryBorrower->website }}</a></dd>
                </div>
            @endif

            @if ($enquiry)
                @if ($enquiry->primaryBankName())
                    <div class="col-3 mb-3">
                        <dt>Primary Bank</dt>
                        <dd>{{ $enquiry->primaryBankName() }}</dd>
                    </div>
                @endif

                @if (filled($enquiry->tenure_with_primary_bank))
                    <div class="col-3">
                        <dt>Primary Bank Tenure</dt>
                        <dd>{{ $enquiry->tenure_with_primary_bank }} years</dd>
                    </div>
                @endif

                @if ($enquiry->financial_conduct)
                    <div class="col-3">
                        <dt>Financial Conduct</dt>
                        <dd>{{ $enquiry->financial_conduct->value }}</dd>
                    </div>
                @endif

                @if (filled($enquiry->number_of_employees))
                    <div class="col-3">
                        <dt>Employees</dt>
                        <dd>{{ $enquiry->number_of_employees }}</dd>
                    </div>
                @endif
            </dl><!-- /.row -->
        @endif

        @if (filled($keyContacts))
            <p class="h3">Key Contacts</p>
            <table class="table">
                <thead>
                    <tr>
                    <th style="width: 25%">Role</th>
                        <th style="width: 25%">Name</th>
                        <th style="width: 25%">Mobile</th>
                        <th style="width: 50%">Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($keyContacts as $keyContact)
                        <tr>
                            <td>{{ $keyContact->commercial_role ?: '-' }}</td>
                            <td>{{ $keyContact->fullname() ?: 'Contact' }}</td>
                            <td>{{ $keyContact->mobile_phone ?: '-' }}</td>
                            <td>{{ $keyContact->email ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table><!-- /.table -->
        @endif
    @endif

    @if ($shouldDisplayBusinessBackground)
        <div class="avoid-break mb-6">
            <p class="h2">Customer Background</p>

            {{ $businessBackground }}
        </div>
    @endif

    @if ($shouldDisplayBusinessStrategy)
        <div class="avoid-break mb-6">
            <p class="h2">Business Strategy</p>

            {{ $businessStrategy }}
        </div>
    @endif

    @if ($shouldDisplayManagementExperience)
        <div class="avoid-break mb-6">
            <p class="h2">Management Experience</p>

            {{ $managementExperience }}
        </div>
    @endif
</section><!-- /.client-overview -->
