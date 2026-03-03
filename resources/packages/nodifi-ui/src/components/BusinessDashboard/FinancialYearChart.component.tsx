import Card from '@mui/material/Card';
import CardContent from '@mui/material/CardContent';
import Typography from '@mui/material/Typography';
import ApexCharts from 'apexcharts';
import { useMemo } from 'react';
import ReactApexChart from 'react-apexcharts';

import type { FinancialYearChartData } from './businessDashboard.types';

interface FinancialYearChartProps {
  title: string;
  data: FinancialYearChartData;
  yAxisFormatter?: (val: number) => string;
}

export const FinancialYearChart = ({ title, data, yAxisFormatter }: FinancialYearChartProps) => {
  const series: ApexAxisChartSeries = useMemo(
    () => [
      { name: 'Current Year', data: data.currentYear },
      { name: 'Previous Year', data: data.previousYear },
    ],
    [data]
  );

  const options: ApexCharts.ApexOptions = useMemo(
    () => ({
      chart: {
        type: 'bar',
        toolbar: { show: false },
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: '60%',
          borderRadius: 2,
        },
      },
      xaxis: {
        categories: data.months,
      },
      yaxis: {
        labels: {
          formatter: yAxisFormatter ?? ((val: number) => String(val)),
        },
      },
      dataLabels: { enabled: false },
      stroke: {
        show: true,
        width: 2,
        colors: ['transparent'],
      },
      colors: ['#1976D2', '#BDBDBD'],
      legend: {
        position: 'top',
        horizontalAlign: 'right',
      },
      tooltip: {
        y: {
          formatter: yAxisFormatter ?? ((val: number) => String(val)),
        },
      },
      fill: {
        opacity: 1,
      },
      grid: {
        borderColor: '#f0f0f0',
      },
    }),
    [data, yAxisFormatter]
  );

  return (
    <Card>
      <CardContent>
        <Typography variant="subtitle1" fontWeight="bold" gutterBottom>
          {title}
        </Typography>
        <ReactApexChart options={options} series={series} type="bar" height={280} />
      </CardContent>
    </Card>
  );
};
