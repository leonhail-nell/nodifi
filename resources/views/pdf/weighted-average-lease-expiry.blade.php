<!DOCTYPE html>
<html lang=en>
<head>
    <title>Weighted Average Lease Calculator</title>

    <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
    <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">
</head>
<body>
    <x-credit-papers.weighted-average-lease-expiry
        :input="$input"
        :calculatorName="$calculatorName"
        calculatorId="standalone-pdf"
        :logoPath="$logoPath"
    />
</body>
</html>
