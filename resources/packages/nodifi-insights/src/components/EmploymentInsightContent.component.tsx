import { Box, Stack, Typography } from '@mui/material';
import { DateFormat } from '@nodifi/ui';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { NodifiInsightsItem } from '../types';

export const EmploymentInsightContent = ({ insight }: { insight: NodifiInsightsItem }) => {
  const name = useMemo(() => insight.items.find((item) => item.label === 'Name'), [insight.items]);
  const firstReported = useMemo(() => insight.items.find((item) => item.label === 'First Reported'), [insight.items]);
  const lastReported = useMemo(() => insight.items.find((item) => item.label === 'Last Reported'), [insight.items]);
  const status = useMemo(() => insight.items.find((item) => item.label === 'Status'), [insight.items]);

  return (
    <Stack direction={'row'} spacing={1} alignItems="center" justifyContent="space-between">
      <Typography variant="body2" sx={{ whiteSpace: 'pre-line' }}>
        {name?.value}
      </Typography>
      <Stack direction="row" spacing={0.5} alignItems={'center'}>
        <Box px={1.5}>
          <Typography fontSize={(theme) => ({ fontSize: theme.spacing(1.5) })} color={'textSecondary'}>
            {status?.label}
          </Typography>
          <Typography fontSize={(theme) => ({ fontSize: theme.spacing(1.5) })}>{status?.value}</Typography>
        </Box>
        <Box px={1.5}>
          <Typography fontSize={(theme) => ({ fontSize: theme.spacing(1.5) })} color={'textSecondary'}>
            {firstReported?.label}
          </Typography>
          <Typography fontSize={(theme) => ({ fontSize: theme.spacing(1.5) })}>
            {format(firstReported?.value ?? '', DateFormat.DAY_MONTH_YEAR)}
          </Typography>
        </Box>
        <Box px={1.5}>
          <Typography fontSize={(theme) => ({ fontSize: theme.spacing(1.5) })} color={'textSecondary'}>
            {lastReported?.label}
          </Typography>
          <Typography fontSize={(theme) => ({ fontSize: theme.spacing(1.5) })}>
            {format(lastReported?.value ?? '', DateFormat.DAY_MONTH_YEAR)}
          </Typography>
        </Box>
      </Stack>
    </Stack>
  );
};
