<!DOCTYPE html>
<html lang=en>

<head>
    <title>Equifax Company File Current</title>
    <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
    <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">
</head>

<body>
    @include('pdf.equifax.company-file-current.business-details', ['details' => $companyFileCurrentData])

    @include('pdf.equifax.company-file-current.credit-data', ['adversePresent' => $companyFileCurrentData->adversePresent])

    @include('pdf.equifax.company-file-current.directors', ['officers' => $companyFileCurrentData->officers])

    @include('pdf.equifax.company-file-current.shares', ['shareHoldings' => $companyFileCurrentData->shareHoldings])

    @include('pdf.equifax.company-file-current.company-details', ['details' => $companyFileCurrentData->company])

    @include('pdf.equifax.company-file-current.organisation-details', ['details' => $companyFileCurrentData->organisation])

    @include('pdf.equifax.company-file-current.addresses', ['addresses' => $companyFileCurrentData->addresses])

    @include('pdf.equifax.company-file-current.company-officers', ['officers' => $companyFileCurrentData->officers])

    @include('pdf.equifax.company-file-current.share-structure', ['shareStructure' => $companyFileCurrentData->shareStructure])

    @include('pdf.equifax.company-file-current.share-holdings', ['shareHoldings' => $companyFileCurrentData->shareHoldings])

    @include('pdf.equifax.company-file-current.external-administraion-documents', ['documents' => $companyFileCurrentData->externalAdminDocuments])

    @include('pdf.equifax.company-file-current.documents', ['documents' => $companyFileCurrentData->documents])

    @include('pdf.equifax.company-file-current.charges', ['charges' => $companyFileCurrentData->charges])

    @include('pdf.equifax.company-file-current.pre-asic-documents', ['documents' => $companyFileCurrentData->preAsicDocuments])

    @include('pdf.equifax.company-file-current.annual-returns', ['annualReturns' => $companyFileCurrentData->annualReturns])

    @include('pdf.equifax.company-file-current.financial-reports', ['financialReports' => $companyFileCurrentData->financialReports, 'generalMessages' => $companyFileCurrentData->generalMessages ])
</body>
</html>
