import { Stack, Typography } from '@mui/material';
import ApexCharts from 'apexcharts';
import { useMemo } from 'react';
import ReactApexChart from 'react-apexcharts';
import { formatCurrency } from '../../../../utils';

export const EbitdaChart = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['profitability']['data'];
}) => {
  const options: ApexCharts.ApexOptions = useMemo(
    () => ({
      series: [
        {
          name: 'EBITDA',
          data: data?.map((period) => Number(period?.ebitda?.value)) || [],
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
      <Typography variant="h4">EBITDA</Typography>
      <ReactApexChart options={options} series={options.series} type={'bar'} />
    </Stack>
  );
};
