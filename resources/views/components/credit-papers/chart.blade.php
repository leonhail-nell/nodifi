<div>
    <div id="{{ $id }}"></div>

    <script>
        {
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
                            @if ($formatAsPercentage ?? false)
                                return val + " %";
                            @else
                                return val;
                            @endif
                        },
                    offsetY: -25,
                    style: {
                        fontSize: '12px',
                        colors: ["#304758"]
                    }
                },
                series: [{
                    name: 'revenue-growth',
                    data: [
                        @foreach($series as $data)
                            '{{ $data }}',
                        @endforeach
                    ]
                }],
                xaxis: {
                    categories: [
                        @foreach($category as $label)
                            '{{ $label }}',
                        @endforeach
                    ]
                },
                yaxis: {
                    tickAmount: 5,
                    forceNiceScale: true,
                }
            }

            var chart = new ApexCharts(document.querySelector("#{{ $id }}"), options);

            chart.render();
        }
    </script>
</div>
