import Box from '@mui/material/Box';
import Card from '@mui/material/Card';
import CardContent from '@mui/material/CardContent';
import LinearProgress from '@mui/material/LinearProgress';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';

import type { ConversionRateData } from './businessDashboard.types';

interface ConversionRateCardProps {
  data: ConversionRateData;
}

export const ConversionRateCard = ({ data }: ConversionRateCardProps) => {
  return (
    <Card sx={{ height: '100%' }}>
      <CardContent>
        <Stack spacing={1.5}>
          <Typography variant="subtitle2" color="text.secondary">
            {data.label}
          </Typography>

          <Typography variant="h3" fontWeight="bold">
            {data.percentage}%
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
        </Stack>
      </CardContent>
    </Card>
  );
};
