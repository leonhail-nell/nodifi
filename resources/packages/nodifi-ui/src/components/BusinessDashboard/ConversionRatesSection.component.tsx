import CircularProgress from '@mui/material/CircularProgress';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { ContentLoader } from '../common/ContentLoader.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { StatCard } from './StatCard.component';

interface ConversionRatesSectionProps {
  isLoading: boolean;
  data?: App.Data.Charts.CategoricalData;
}

export const ConversionRatesSection = ({ isLoading, data }: ConversionRatesSectionProps) => {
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

        {data && (
          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            {data?.categories.map((category, index) => (
              <StatCard
                key={category}
                title={category}
                format="percentage"
                value={data.series[0]?.values[index]}
                isLoading={isLoading}
                data={data}
              />
            ))}
          </LayoutGrid>
        )}
      </Stack>
    </Stack>
  );
};
