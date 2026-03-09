import { Box, CircularProgress } from '@mui/material';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import ApexCharts from 'apexcharts';
import { useMemo } from 'react';
import ReactApexChart from 'react-apexcharts';
import { ColourSequence } from '../../constants/charts';
import { ContentLoader } from '../common/ContentLoader.component';

interface ActiveDealsCardProps {
  isLoading?: boolean;
  data?: App.Data.Charts.CategoricalData;
}

export const ActiveDealsCard = ({ isLoading, data }: ActiveDealsCardProps) => {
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
          barHeight: 16,
          borderRadius: 8,
        },
      },
      xaxis: {
        categories: [''],
        labels: { show: false },
        axisBorder: { show: false },
        axisTicks: { show: false },
        // We add some padding on the chart boundaries as ApexCharts cuts
        // off the edge of the bar.
        max: (data?.series[0]?.total ?? 0) + (data?.series[0]?.total ?? 0) * 0.01,
        min: 0,
      },
      yaxis: {
        labels: { show: true },
      },
      grid: { show: false },
      dataLabels: { enabled: false },
      tooltip: {
        theme: 'dark',
        markee: () => false,
        style: {
          fontSize: '12px',
          fontFamily: 'Inter',
        },
      },
      legend: { show: false },
      colors: [...ColourSequence],
    }),
    [data]
  );

  const series = useMemo(
    () =>
      data?.categories?.map((category, index) => ({
        name: category,
        data: [data.series[0].values[index]],
      })),
    [data]
  );

  return (
    <Box p={2} bgcolor={'grey.50'} height={130} position={'relative'}>
      {!data && <ContentLoader isLoading />}

      {data && (
        <Stack spacing={1}>
          <Stack direction="row" alignItems="baseline" spacing={1}>
            <Typography variant="body2" color="textSecondary">
              Active Deals
              {isLoading && <CircularProgress sx={{ marginLeft: 1 }} size="12px" />}
            </Typography>
          </Stack>

          {data.series[0].total > 0 ? (
            <Box my={-2}>
              <ReactApexChart options={options} series={series} type="bar" height={60} />
            </Box>
          ) : (
            <Box height={28} alignItems="center">
              <Typography variant="small">No data for selection.</Typography>
            </Box>
          )}

          <Stack direction="row" spacing={2} flexWrap="wrap">
            <Typography variant="h1" fontWeight="bold">
              {data?.series[0]?.total}
            </Typography>
          </Stack>
        </Stack>
      )}
    </Box>
  );
};
