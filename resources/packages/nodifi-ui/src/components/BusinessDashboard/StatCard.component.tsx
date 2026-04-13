import { Box, CircularProgress, LinearProgress } from '@mui/material';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { formatCurrency, formatNumber } from '@nodifi/utils';
import ApexCharts from 'apexcharts';
import { useMemo } from 'react';
import ReactApexChart from 'react-apexcharts';
import { ContentLoader } from '../../components';
import { ColourSequence } from '../../constants';

interface StatCardProps {
  title: string;
  format: 'number' | 'currency' | 'percentage';
  subtitle?: string;
  // Supports a single aggregate value.
  value?: number;
  // Supports single series categorical data.
  data?: App.Data.Charts.CategoricalData;
  isLoading?: boolean;
}

export const StatCard = ({ title, value, format, subtitle, data, isLoading }: StatCardProps) => {
  const formattedValue = useMemo(() => {
    if (format === 'currency') {
      return formatCurrency(value, 0);
    }

    if (format === 'number') {
      return formatNumber({ value }) || '0';
    }

    return ((value ?? 0) * 100).toFixed(0) + '%';
  }, [value, format]);

  const chartOptions: ApexCharts.ApexOptions = useMemo(
    () => ({
      chart: {
        type: 'bar',
        stacked: true,
        toolbar: { show: false },
        sparkline: { enabled: true },
        animations: {
          enabled: false,
          dynamicAnimation: {
            enabled: false,
          },
        },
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

  const chartSeries = useMemo(
    () =>
      data?.categories?.map((category, index) => ({
        name: category,
        data: [data.series[0]?.values[index]],
      })),
    [data]
  );

  return (
    <Box p={2} bgcolor={'grey.50'} minHeight={142} position={'relative'}>
      {isLoading && !data && value === undefined && <ContentLoader isLoading />}

      {(!isLoading || data || value !== undefined) && (
        <Stack spacing={0}>
          <Stack direction="column" alignItems="baseline" spacing={0}>
            <Typography variant="body2" color="textSecondary">
              {title}
              {isLoading && <CircularProgress sx={{ marginLeft: 1 }} size="12px" />}
            </Typography>
            <Typography variant="small" color="textSecondary" mt={-0.5}>
              {subtitle || <>&nbsp;</>}
            </Typography>
          </Stack>

          {data && format === 'number' && data.series[0]?.total > 0 && (
            <Box my={-2}>
              <ReactApexChart options={chartOptions} series={chartSeries} type="bar" height={68} />
            </Box>
          )}

          {value !== undefined && format === 'percentage' && (
            <Box height={36}>
              <LinearProgress
                variant="determinate"
                value={value * 100}
                color="primary"
                sx={{
                  marginTop: 0.5,
                  marginX: 0.25,
                  height: 16,
                  borderRadius: 8,
                  backgroundColor: 'grey.200',
                  '& .MuiLinearProgress-bar': {
                    borderRadius: 4,
                    transition: 'none',
                  },
                }}
              />

              <Box sx={{ position: 'relative', mt: 0.25, height: 16, mx: 1 }}>
                {[0, 25, 50, 75, 100].map((marker) => (
                  <Typography
                    key={marker}
                    variant="caption"
                    color="text.secondary"
                    sx={{
                      position: 'absolute',
                      left: `${marker}%`,
                      transform: 'translateX(-50%)',
                      fontSize: '0.65rem',
                    }}
                  >
                    {marker}%
                  </Typography>
                ))}
              </Box>
            </Box>
          )}

          {(!data || data?.series[0]?.total === 0) && (
            <Box height={36} alignItems="center">
              {data && <Typography variant="small">No data for selection.</Typography>}
            </Box>
          )}

          <Stack direction="row" spacing={2} flexWrap="wrap">
            <Typography variant="h1" fontWeight={600} fontSize={'29px'}>
              {formattedValue}
            </Typography>
          </Stack>
        </Stack>
      )}
    </Box>
  );
};
