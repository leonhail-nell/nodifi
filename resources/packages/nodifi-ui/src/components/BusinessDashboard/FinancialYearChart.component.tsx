import { Box, CircularProgress, Stack } from '@mui/material';
import Typography from '@mui/material/Typography';
import { useMemo } from 'react';
import ReactApexChart from 'react-apexcharts';
import { ContentLoader } from '../../components';
import { ColourSequence } from '../../constants';

interface FinancialYearChartProps {
  title: string;
  data?: App.Data.Charts.CategoricalData;
  isLoading: boolean;
  yAxisFormatter?: (val: number) => string;
  yTooltipFormatter?: (val: number) => string;
}

const PREV_FY_SERIES = 'Last Financial Year';

export const FinancialYearChart = ({
  title,
  data,
  yAxisFormatter,
  isLoading,
  yTooltipFormatter,
}: FinancialYearChartProps) => {
  const series: ApexAxisChartSeries = useMemo(
    () =>
      data?.series.map((s) =>
        s.label === PREV_FY_SERIES
          ? {
              name: s.label,
              type: 'line',
              data: s.values,
            }
          : {
              name: s.label,
              type: 'column',
              data: s.values,
            }
      ) ?? [],
    [data]
  );

  const options: ApexCharts.ApexOptions = useMemo(() => {
    const lastFYIndex = Math.max(0, data?.series.findIndex((s) => s.label === PREV_FY_SERIES) ?? 0);
    const lastFYColour = ColourSequence[lastFYIndex % ColourSequence.length];

    return {
      chart: {
        type: 'line',
        toolbar: { show: false },
        stacked: true,
        height: 132,
        animations: {
          enabled: false,
          dynamicAnimation: {
            enabled: false,
          },
        },
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: '80%',
          borderRadius: 0,
        },
      },
      xaxis: {
        categories: data?.categories ?? [],
      },
      yaxis: {
        labels: {
          formatter: yAxisFormatter ?? ((val: number) => String(val)),
        },
      },
      dataLabels: { enabled: false },
      stroke: {
        curve: 'straight',
        width: data?.series.map((s) => (s.label === PREV_FY_SERIES ? 2 : 0)) ?? [],
      },
      colors: [...ColourSequence],
      legend: {
        position: 'bottom',
        showForSingleSeries: true,
        horizontalAlign: 'left',
        customLegendItems: ['Last Financial Year'],
        markers: {
          fillColors: [lastFYColour],
        },
      },
      tooltip: {
        theme: 'dark',
        markee: () => false,
        style: {
          fontSize: '12px',
          fontFamily: 'Inter',
        },
        y: {
          formatter: yTooltipFormatter ?? ((val: number) => String(val)),
        },
      },
      fill: {
        opacity: 1,
      },
      grid: {
        borderColor: '#f0f0f0',
      },
    };
  }, [data?.categories, data?.series, yAxisFormatter, yTooltipFormatter]);

  return (
    <Box p={2} bgcolor={'grey.50'} position={'relative'} justifyContent="center" alignItems="center" height={350}>
      {isLoading && !data && <ContentLoader isLoading />}

      {data && (
        <Stack spacing={0}>
          <Stack direction="column" alignItems="baseline" spacing={0}>
            <Typography variant="body2" color="textSecondary">
              {title}
              {isLoading && <CircularProgress sx={{ marginLeft: 1 }} size="12px" />}
            </Typography>
          </Stack>

          <ReactApexChart options={options} series={series} type="bar" height={280} />
        </Stack>
      )}
    </Box>
  );
};
