import { Box, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { NewCrmInsightItem } from '../../types';
import { LayoutGrid } from './LayoutGrid/LayoutGrid';
import { LayoutGridItem } from './LayoutGrid/LayoutGridItem';

export const InsightsSection = ({ insights }: { insights: NewCrmInsightItem[] }) => {
  const getBreakpoints = useCallback((count: number) => {
    return { sm: 6, md: count <= 2 ? 6 : count === 3 ? 4 : 3 };
  }, []);

  return (
    <Stack spacing={1}>
      <Typography variant="h4">Insights</Typography>
      <Box borderRadius={1} border={(theme) => `1px solid ${theme.palette.grey[300]}`} py={2}>
        <LayoutGrid container spacing={2}>
          {insights.map(({ label, value }) => (
            <LayoutGridItem key={label} breakPoints={getBreakpoints(insights.length)} textAlign="center">
              <Typography variant="body2" color="text.secondary">
                {label}
              </Typography>
              <Typography variant="h3">{value}</Typography>
            </LayoutGridItem>
          ))}
        </LayoutGrid>
      </Box>
    </Stack>
  );
};
