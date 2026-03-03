import Card from '@mui/material/Card';
import CardContent from '@mui/material/CardContent';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import ApexCharts from 'apexcharts';
import { useMemo } from 'react';
import ReactApexChart from 'react-apexcharts';

import type { DealStatus } from './businessDashboard.types';

interface StatCardProps {
  label: string;
  value: number;
  format: 'number' | 'currency';
  subtitle?: string;
  statusBar?: DealStatus[];
}

const currencyFormatter = new Intl.NumberFormat('en-AU', {
  style: 'currency',
  currency: 'AUD',
  maximumFractionDigits: 0,
});

const numberFormatter = new Intl.NumberFormat('en-AU');

export const StatCard = ({ label, value, format, subtitle, statusBar }: StatCardProps) => {
  const formattedValue = format === 'currency' ? currencyFormatter.format(value) : numberFormatter.format(value);

  const chartOptions: ApexCharts.ApexOptions = useMemo(
    () => ({
      chart: {
        type: 'bar',
        stacked: true,
        toolbar: { show: false },
        sparkline: { enabled: true },
      },
      plotOptions: {
        bar: {
          horizontal: true,
          barHeight: '100%',
          borderRadius: 4,
        },
      },
      xaxis: {
        categories: [''],
        labels: { show: false },
        axisBorder: { show: false },
        axisTicks: { show: false },
      },
      yaxis: { labels: { show: false } },
      grid: { show: false },
      dataLabels: { enabled: false },
      tooltip: {
        y: {
          formatter: (val: number) => `${val}`,
        },
      },
      legend: { show: false },
      colors: statusBar?.map((s) => s.colour) ?? [],
    }),
    [statusBar]
  );

  const chartSeries = useMemo(
    () =>
      statusBar?.map((status) => ({
        name: status.label,
        data: [status.count],
      })) ?? [],
    [statusBar]
  );

  return (
    <Card sx={{ height: '100%' }}>
      <CardContent>
        <Stack spacing={1}>
          <Typography variant="subtitle2" color="text.secondary">
            {label}
          </Typography>

          <Typography variant="h4" fontWeight="bold">
            {formattedValue}
          </Typography>

          {subtitle && (
            <Typography variant="caption" color="text.secondary">
              {subtitle}
            </Typography>
          )}

          {statusBar && statusBar.length > 0 && (
            <ReactApexChart options={chartOptions} series={chartSeries} type="bar" height={30} />
          )}
        </Stack>
      </CardContent>
    </Card>
  );
};
