import { formatCurrency } from '@/utils';
import { Stack, Typography } from '@mui/material';
import ApexCharts from 'apexcharts';
import { useMemo } from 'react';
import ReactApexChart from 'react-apexcharts';

export const EbitdaoChart = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['profitability']['data'];
}) => {
  const options: ApexCharts.ApexOptions = useMemo(
    () => ({
      series: [
        {
          name: 'EBITDAO',
          data: data?.map((period) => Number(period?.ebitdao?.value)) || [],
        },
      ],
      xaxis: {
        categories: data?.map((period) => `FY${period.year}`) || [],
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: '40%',
          dataLabels: {
            position: 'top',
          },
        },
      },
      dataLabels: {
        enabled: true,
        formatter: (val) => formatCurrency(`${val}`, 0),
        offsetY: -25,
        style: {
          colors: ['#304758'],
        },
      },
      stroke: {
        show: true,
        width: 2,
        colors: ['transparent'],
      },
      yaxis: {
        labels: {
          formatter: (val) => formatCurrency(val, 0),
        },
      },
      fill: {
        opacity: 1,
      },
    }),
    [data]
  );

  return (
    <Stack spacing={3}>
      <Typography variant="h4">EBITDAO</Typography>
      <ReactApexChart options={options} series={options.series} type={'bar'} />
    </Stack>
  );
};
