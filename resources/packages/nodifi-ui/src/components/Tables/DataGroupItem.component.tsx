import ExpandMore from '@mui/icons-material/ExpandMore';
import { Box, BoxProps, Divider, Stack, Typography } from '@mui/material';
import { marked } from 'marked';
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
              <Box
                dangerouslySetInnerHTML={{ __html: marked.parse(summary) }}
                sx={{ p: 2, whiteSpace: 'break-spaces' }}
              />
            )}
          </Box>
        </Box>
        <Divider />
      </Box>
    );
  }
);
