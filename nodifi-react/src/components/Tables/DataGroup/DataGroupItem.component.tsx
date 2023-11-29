import { ExpandMore } from '@mui/icons-material';
import { Box, BoxProps, Divider, Stack, Typography } from '@mui/material';
import { Ref, memo } from 'react';

interface DataCardsItemProps extends BoxProps {
  label?: string;
  summary?: string;
  expanded: boolean;
  expandedHeight: number;
  showExpander?: boolean;
  refProp?: Ref<HTMLDivElement>;
  onClick?: () => void;
}

export const DataGroupItem = memo(
  ({ label, summary, expanded, expandedHeight, showExpander, refProp, onClick, ...rest }: DataCardsItemProps) => {
    return (
      <Box onClick={() => onClick && onClick()} {...rest}>
        <Stack direction="row" justifyContent="space-between" alignItems="center" sx={{ p: 2, height: 50 }}>
          <Typography variant="body1">{label}</Typography>
          {showExpander && <ExpandMore sx={{ transform: expanded ? 'rotate(180deg)' : 'rotate(0deg)' }} />}
        </Stack>
        <Box
          sx={{
            height: expanded ? expandedHeight || 'auto' : 0,
            overflow: 'hidden',
            transition: 'height 0.3s ease-in-out',
          }}
        >
          <Box ref={refProp}>
            <Divider />
            {summary && (
              <Typography variant="body1" sx={{ p: 2 }}>
                {summary}
              </Typography>
            )}
          </Box>
        </Box>
        <Divider />
      </Box>
    );
  }
);
