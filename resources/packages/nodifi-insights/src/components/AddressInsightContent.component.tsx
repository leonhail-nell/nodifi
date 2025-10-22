import { Box, Stack, Typography } from '@mui/material';
import { DateFormat } from '@nodifi/ui';
import { fullAddressString } from '@nodifi/utils';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { NodifiInsightsItem } from '../types';

export const AddressInsightContent = ({ insight }: { insight: NodifiInsightsItem }) => {
  const firstReported = useMemo(() => insight.items.find((item) => item.label === 'First Reported'), [insight.items]);
  const lastReported = useMemo(() => insight.items.find((item) => item.label === 'Last Reported'), [insight.items]);

  return (
    <Stack direction={'row'} spacing={1} alignItems="center">
      <Typography variant="body2" sx={{ whiteSpace: 'pre-line' }}>
        {fullAddressString(insight.items)}
      </Typography>
      <Stack direction="row" spacing={0.5} alignItems={'center'}>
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
