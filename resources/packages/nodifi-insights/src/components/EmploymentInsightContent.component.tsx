import { Box, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { NodifiInsightsItem } from '../types';

export const EmploymentInsightContent = ({ insight }: { insight: NodifiInsightsItem }) => {
  const name = useMemo(() => insight.items.find((item) => item.label === 'Name'), [insight.items]);
  const firstReported = useMemo(() => insight.items.find((item) => item.label === 'First Reported'), [insight.items]);
  const lastReported = useMemo(() => insight.items.find((item) => item.label === 'Last Reported'), [insight.items]);

  return (
    <Stack direction={'row'} spacing={1} alignItems="center">
      <Typography variant="body2" sx={{ whiteSpace: 'pre-line' }}>
        {name?.value}
      </Typography>
      <Stack direction="row" spacing={0.5} alignItems={'center'}>
        <Box px={1.5}>
          <Typography variant={'caption'}>{firstReported?.label}</Typography>
          <Typography variant={'body1'}>{firstReported?.value}</Typography>
        </Box>
        <Box px={1.5}>
          <Typography variant={'caption'}>{lastReported?.label}</Typography>
          <Typography variant={'body1'}>{lastReported?.value}</Typography>
        </Box>
      </Stack>
    </Stack>
  );
};
