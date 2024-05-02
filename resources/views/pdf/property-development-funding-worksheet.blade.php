<!DOCTYPE html>
<html lang=en>
<head>
    <title>Property Development Funding Worksheet</title>

    <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
    <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">
</head>
<body>
    <x-credit-papers.property-development-funding-worksheet
        :input="$input"
        :calculatorName="$calculatorName"
        calculatorId="standalone-pdf"
        :logoPath="$logoPath"
    />
</body>
</html>
