<!DOCTYPE html>
<html lang=en>
<head>
    
    <title>Credit Paper</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.48.0/apexcharts.min.css" />
    <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
    <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.48.0/apexcharts.min.js"></script>
    <script src="{{ url('assets/js/ApexTree.min.js') }}"></script>
</head>
<body>
    @include('pdf.credit-paper.cover')
    
    @include('pdf.credit-paper.table-of-contents')

    @include('pdf.credit-paper.introduction')
    
    @include('pdf.credit-paper.client-overview')
        
    @include('pdf.credit-paper.consolidated-group')

    @include('pdf.credit-paper.entity-structure')

    @include('pdf.credit-paper.business-data')

    @include('pdf.credit-paper.proposed-facilities')

    @include('pdf.credit-paper.annexures-title-page')

    @include('pdf.credit-paper.bas-profit-calculator')

    @include('pdf.credit-paper.statement-of-position')

    @include('pdf.credit-paper.property-development-funding-worksheet')

    @include('pdf.credit-paper.weighted-average-lease-calculator')

    @include('pdf.credit-paper.people-details')

    <script>

        var options = {
        chart: {
            type: 'bar',
            animations: {
                enabled: false
            },
            toolbar: {
                show: false,
            }
        },
        plotOptions: {
            bar: {
                dataLabels: {
                    position: 'top',
                },
            },
        },
        dataLabels: {
            enabled: true,
                formatter: function (val) {
                    return val + " %";
                },
            offsetY: -22,
            style: {
                fontSize: '12px',
                colors: ["#304758"]
            }
        },
        series: [{
            name: 'revenue-growth',
            data: [7.25,7.25,9,14]
        }],
        xaxis: {
            categories: ['FY2021','FY2022','FY2023','FY2024']
        },
        yaxis: {
            tickAmount: 5,
            forceNiceScale: true,
            // stepSize: 2,
            min: 0,
            max: 16
        }
        }

        var chart = new ApexCharts(document.querySelector(".chart-revenue-growth"), options);

        chart.render();

    </script>

</body>
</html>
