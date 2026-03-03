import Card from '@mui/material/Card';
import CardContent from '@mui/material/CardContent';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import ApexCharts from 'apexcharts';
import { useMemo } from 'react';
import ReactApexChart from 'react-apexcharts';

import type { ActiveDealsData } from './businessDashboard.types';

interface ActiveDealsCardProps {
  data: ActiveDealsData;
}

export const ActiveDealsCard = ({ data }: ActiveDealsCardProps) => {
  const options: ApexCharts.ApexOptions = useMemo(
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
      yaxis: {
        labels: { show: false },
      },
      grid: { show: false },
      dataLabels: { enabled: false },
      tooltip: {
        y: {
          formatter: (val: number) => `${val} deals`,
        },
      },
      legend: { show: false },
      colors: data.statuses.map((s) => s.colour),
    }),
    [data]
  );

  const series = useMemo(
    () =>
      data.statuses.map((status) => ({
        name: status.label,
        data: [status.count],
      })),
    [data]
  );

  return (
    <Card>
      <CardContent>
        <Stack spacing={1}>
          <Stack direction="row" alignItems="baseline" spacing={1}>
            <Typography variant="h6">Active Deals</Typography>
            <Typography variant="h4" fontWeight="bold">
              {data.total}
            </Typography>
          </Stack>

          <ReactApexChart options={options} series={series} type="bar" height={60} />

          <Stack direction="row" spacing={2} flexWrap="wrap">
            {data.statuses.map((status) => (
              <Stack key={status.label} direction="row" alignItems="center" spacing={0.5}>
                <span
                  style={{
                    width: 10,
                    height: 10,
                    borderRadius: '50%',
                    backgroundColor: status.colour,
                    display: 'inline-block',
                  }}
                />
                <Typography variant="caption" color="text.secondary">
                  {status.label} ({status.count})
                </Typography>
              </Stack>
            ))}
          </Stack>
        </Stack>
      </CardContent>
    </Card>
  );
};
