import { Box, Stack, Typography } from '@mui/material';
import { DateFormat } from '@nodifi/ui';
import { format, isValid, parseISO } from 'date-fns';
import { useMemo } from 'react';
import { NodifiInsightsItem } from '../types';

export const DefaultInsightsContent = ({ insight }: { insight: NodifiInsightsItem }) => {
  const isGroupedInsight = useMemo(() => insight.items.length > 1, [insight.items]);

  return (
    <Stack direction={'row'} spacing={1} alignItems="center" justifyContent="space-between">
      {isGroupedInsight ? (
        <>
          <Typography variant="body2">{insight.label}</Typography>
          <Stack direction="row" spacing={0.5} alignItems={'center'}>
            {insight.items.map((item, index) => (
              <Box key={`insight-item-${index}`} px={1.5}>
                <Typography fontSize={(theme) => ({ fontSize: theme.spacing(1.5) })} color={'textSecondary'}>
                  {item.label}
                </Typography>
                <Typography fontSize={(theme) => ({ fontSize: theme.spacing(1.5) })}>
                  {isValid(parseISO(item.value)) ? format(item.value, DateFormat.DAY_MONTH_YEAR) : item.value}
                </Typography>
              </Box>
            ))}
          </Stack>
        </>
      ) : (
        <>
          <Typography variant="body2">{insight.items.at(0)?.label}</Typography>
          <Typography color="text.primary">{insight.items.at(0)?.value}</Typography>
        </>
      )}
    </Stack>
  );
};
