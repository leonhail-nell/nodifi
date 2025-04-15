import { Box, Stack, Typography, alpha } from '@mui/material';
import { useMemo } from 'react';
import { MAX_RANGE, MIN_RANGE, NEGATIVE_RANGE, SLIDER_WIDTH, masterScaleRanges } from '../../constants';

export interface MasterScaleRangeProps {
  value: number;
}

export const MasterScaleRange = ({ value = 0 }: MasterScaleRangeProps) => {
  const rangeValue = useMemo(() => (value >= MAX_RANGE ? MAX_RANGE : value <= MIN_RANGE ? MIN_RANGE : value), [value]);
  const selectedRange = useMemo(() => masterScaleRanges.find((obj) => rangeValue <= obj.range), [rangeValue]);
  const indicatorPercentage = useMemo(() => {
    return ((rangeValue + NEGATIVE_RANGE) / (MAX_RANGE + NEGATIVE_RANGE)) * 100;
  }, [rangeValue]);

  return (
    <Stack>
      <Stack position={'relative'} px={`-${SLIDER_WIDTH}px`}>
        <Box
          sx={(theme) => ({
            backgroundColor: alpha(theme.palette.common.black, 0.2),
            position: 'absolute',
            left: `calc(${indicatorPercentage}% - ${SLIDER_WIDTH / 2}px)`,
            borderRadius: 1,
            top: -4,
            width: SLIDER_WIDTH,
            height: 28,
            border: `2px solid ${theme.palette.grey[800]}`,
          })}
        />
      </Stack>
      <Stack direction={'row'} borderRadius={1} overflow={'hidden'}>
        {masterScaleRanges.map((range) => (
          <Box
            key={range.color}
            height={20}
            width={range.percent}
            sx={{
              backgroundColor: range.color,
            }}
          />
        ))}
      </Stack>
      <Stack direction={'row'} justifyContent={'space-between'} pt={1}>
        <Typography variant="small">Increased Risk</Typography>
        <Typography variant="body2" color={selectedRange?.color}>
          {value} &nbsp; {selectedRange?.type}
        </Typography>
        <Typography variant="small">Reduced Risk</Typography>
      </Stack>
    </Stack>
  );
};
