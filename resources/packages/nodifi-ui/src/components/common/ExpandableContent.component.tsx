import ExpandMore from '@mui/icons-material/ExpandMore';
import { Box, Button, Collapse, Stack, Typography } from '@mui/material';
import { marked } from 'marked';
import { ReactNode, useLayoutEffect, useMemo, useRef, useState } from 'react';
import { useWindowSize } from '../../hooks';

interface ExpandableContentProps {
  label?: string;
  content: ReactNode | string;
  maxLines?: number;
}

export const ExpandableContent = ({ label, content, maxLines = 5 }: ExpandableContentProps) => {
  const [expanded, setExpanded] = useState(false);
  const [showButton, setShowButton] = useState(false);
  const contentRef = useRef<HTMLDivElement>(null);
  const { width: windowWidth } = useWindowSize();

  const lineHeight = 1.4;

  const hasVisibleContent = useMemo(() => {
    if (typeof content === 'string') {
      const tempDiv = document.createElement('div');
      tempDiv.innerHTML = content;
      return tempDiv.textContent.trim().length > 0;
    }

    return true;
  }, [content]);

  useLayoutEffect(() => {
    if (contentRef.current) {
      const element = contentRef.current;
      const fontSize = parseFloat(window.getComputedStyle(element).fontSize);
      const threshold = maxLines * lineHeight * fontSize;

      // Add a small buffer (e.g., 2px) to account for rounding issues
      setShowButton(element.scrollHeight > threshold + 2);
    }
  }, [maxLines, windowWidth]);

  if (!content || !hasVisibleContent) return null;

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
          <Stack
            ref={contentRef}
            sx={{
              'p, div': { margin: 0, wordBreak: 'break-word' },
            }}
          >
            {typeof content === 'string' ? (
              <Box
                dangerouslySetInnerHTML={{
                  __html: marked.parse(content),
                }}
              />
            ) : (
              content
            )}
          </Stack>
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
