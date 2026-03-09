import CircularProgress from '@mui/material/CircularProgress';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { useMemo } from 'react';
import { ContentLoader } from '../common/ContentLoader.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { ConversionRateCard } from './ConversionRateCard.component';

interface ConversionRatesSectionProps {
  isLoading: boolean;
  data?: App.Data.Charts.CategoricalData;
}

export const ConversionRatesSection = ({ isLoading, data }: ConversionRatesSectionProps) => {
  const rates = useMemo(
    () =>
      data?.categories.map((label, index) => ({
        label,
        percentage: (data.series[0]?.values[index] ?? 0) * 100,
        markers: [0, 25, 50, 75, 100],
      })),
    [data]
  );

  return (
    <Stack spacing={2}>
      <Stack direction="row" justifyContent="start" alignItems="end">
        <Typography variant="h3">
          Conversion Rates
          {isLoading && <CircularProgress sx={{ marginLeft: 1 }} size="12px" />}
        </Typography>
        <Typography variant="body1" color="text.secondary" ml={1}>
          (Closed in last 90 Days)
        </Typography>
      </Stack>

      <Stack position="relative">
        {!data && (
          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            <Stack height={134}>
              <ContentLoader isLoading />
            </Stack>
            <Stack height={134}>
              <ContentLoader isLoading />
            </Stack>
            <Stack height={134}>
              <ContentLoader isLoading />
            </Stack>
            <Stack height={134}>
              <ContentLoader isLoading />
            </Stack>
          </LayoutGrid>
        )}

        {rates && (
          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            {rates.map((rate) => (
              <ConversionRateCard isLoading={isLoading} key={rate.label} data={rate} />
            ))}
          </LayoutGrid>
        )}
      </Stack>
    </Stack>
  );
};
