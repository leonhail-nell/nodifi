import { Stack, Typography } from '@mui/material';
import ApexCharts from 'apexcharts';
import { useMemo } from 'react';
import ReactApexChart from 'react-apexcharts';

export const WorkingCapitalDaysChart = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['cashFlow']['cashRatioData'];
}) => {
  const options: ApexCharts.ApexOptions = useMemo(
    () => ({
      series: [
        {
          name: 'Working Capital Days',
          data: data?.map((period) => Number(period.workingCapitalDays.toFixed(2))) || [],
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
      fill: {
        opacity: 1,
      },
    }),
    [data]
  );

  return (
    <Stack spacing={3}>
      <Typography variant="h4">Working Days</Typography>
      <ReactApexChart options={options} series={options.series} type={'bar'} />
    </Stack>
  );
};
