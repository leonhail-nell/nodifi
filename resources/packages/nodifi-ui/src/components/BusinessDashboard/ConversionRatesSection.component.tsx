import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import type { ConversionRateData } from './businessDashboard.types';
import { ConversionRateCard } from './ConversionRateCard.component';

interface ConversionRatesSectionProps {
  data: ConversionRateData[];
}

export const ConversionRatesSection = ({ data }: ConversionRatesSectionProps) => {
  return (
    <Stack spacing={2}>
      <Stack>
        <Typography variant="h6">Conversion Rates</Typography>
        <Typography variant="body2" color="text.secondary">
          Closed in last 90 Days
        </Typography>
      </Stack>
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        {data.map((rate) => (
          <ConversionRateCard key={rate.label} data={rate} />
        ))}
      </LayoutGrid>
    </Stack>
  );
};
