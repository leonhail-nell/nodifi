import { CircularProgress } from '@mui/material';
import Box from '@mui/material/Box';
import LinearProgress from '@mui/material/LinearProgress';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { ContentLoader } from '@nodifi/ui/src/components';
import type { ConversionRateData } from './businessDashboard.types';

interface ConversionRateCardProps {
  isLoading: boolean;
  data: ConversionRateData;
}

export const ConversionRateCard = ({ isLoading, data }: ConversionRateCardProps) => {
  return (
    <Box p={2} bgcolor={'grey.50'} height={134} position={'relative'}>
      {!data && <ContentLoader isLoading />}

      {data && (
        <Stack spacing={1.5}>
          <Typography variant="body2" color="textSecondary">
            {data.label}
            {isLoading && <CircularProgress sx={{ marginLeft: 1 }} size="12px" />}
          </Typography>

          <Box>
            <LinearProgress
              variant="determinate"
              value={data.percentage}
              sx={{
                height: 8,
                borderRadius: 4,
                backgroundColor: 'grey.200',
                '& .MuiLinearProgress-bar': {
                  borderRadius: 4,
                },
              }}
            />

            <Box sx={{ position: 'relative', mt: 0.5, height: 16 }}>
              {data.markers.map((marker) => (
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

          <Typography variant="h2" fontWeight="bold">
            {data.percentage.toFixed(0)}%
          </Typography>
        </Stack>
      )}
    </Box>
  );
};
