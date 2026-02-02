import ExpandMore from '@mui/icons-material/ExpandMore';
import { Box, Button, Collapse, Stack, Typography } from '@mui/material';
import { ReactNode, useLayoutEffect, useRef, useState } from 'react';
import { useWindowSize } from '../../hooks';

interface ExpandableContentProps {
  label?: string;
  children?: ReactNode;
  maxLines?: number;
}

export const ExpandableContent = ({ label, children, maxLines = 5 }: ExpandableContentProps) => {
  const [expanded, setExpanded] = useState(false);
  const [showButton, setShowButton] = useState(false);
  const contentRef = useRef<HTMLDivElement>(null);
  const { width: windowWidth } = useWindowSize();

  const lineHeight = 1.4;

  useLayoutEffect(() => {
    if (contentRef.current) {
      const element = contentRef.current;
      const fontSize = parseFloat(window.getComputedStyle(element).fontSize);
      const threshold = maxLines * lineHeight * fontSize;

      // Add a small buffer (e.g., 2px) to account for rounding issues
      setShowButton(element.scrollHeight > threshold + 2);
    }
  }, [children, maxLines, windowWidth]);

  if (!children) return null;

  return (
    <Stack spacing={1}>
      {label && (
        <Typography variant="body2" color="textSecondary">
          {label}
        </Typography>
      )}
      <Box
        sx={{
          whiteSpace: 'normal',
          lineHeight,
        }}
      >
        <Collapse in={expanded} collapsedSize={`${maxLines * lineHeight}em`} timeout="auto" sx={{ overflow: 'hidden' }}>
          <Box
            ref={contentRef}
            sx={{
              'p, div': { margin: 0, wordBreak: 'break-word' },
            }}
          >
            {children}
          </Box>
        </Collapse>
      </Box>
      {showButton && (
        <Button
          onClick={() => setExpanded(!expanded)}
          color={'info'}
          sx={{ boxShadow: expanded ? 'none' : '0px -17px 10px 2px white' }}
          endIcon={
            <ExpandMore
              sx={{
                transform: expanded ? 'rotate(180deg)' : 'rotate(0deg)',
                transition: '200ms',
              }}
            />
          }
          size={'small'}
        >
          {expanded ? 'View Less' : 'View More'}
        </Button>
      )}
    </Stack>
  );
};
