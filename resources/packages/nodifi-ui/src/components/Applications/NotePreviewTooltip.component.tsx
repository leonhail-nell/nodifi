import { Box, Stack, styled, Tooltip, tooltipClasses, TooltipProps, Typography } from '@mui/material';
import { format } from 'date-fns';

import { marked } from 'marked';
import { useMemo } from 'react';
import { DateFormat } from '../../constants/common';

const StyledTooltip = styled(({ className, ...props }: TooltipProps) => (
  <Tooltip {...props} classes={{ popper: className }} />
))(({ theme }) => ({
  [`& .${tooltipClasses.tooltip}`]: {
    backgroundColor: theme.palette.background.paper,
    color: theme.palette.text.primary,
    boxShadow: theme.shadows[8],
    borderRadius: theme.shape.borderRadius,
    padding: theme.spacing(2),
    width: 480,
    height: 480,
    overflow: 'hidden',
    maxWidth: 'none',
  },
}));

interface NotePreviewTooltipProps {
  note: App.Crm.Deals.Data.Responses.NoteData | null;
}

export const NotePreviewTooltip = ({ note }: NotePreviewTooltipProps) => {
  const hasNoteData = note?.heading || note?.body || note?.author || note?.createdAt;
  const heading = note?.heading ? (note?.heading.endsWith('.') ? note?.heading : `${note?.heading}.`) : null;
  const displayText = [heading, note?.body].filter(Boolean).join(' ');

  const tooltipContent = useMemo(
    () => (
      <Stack sx={{ height: '100%' }}>
        {note?.heading && <Typography variant="body2">{note?.heading}</Typography>}
        {note?.author && <Typography variant="small">{note?.author}</Typography>}
        {note?.createdAt && (
          <Typography variant="small" color="text.secondary">
            {format(note?.createdAt, DateFormat.DAY_MONTH_YEAR)}
          </Typography>
        )}
        {note?.htmlBody && (
          <Box
            sx={{ mt: 0.5, flex: 1, minHeight: 0, overflow: 'hidden' }}
            dangerouslySetInnerHTML={{ __html: marked.parse(note?.htmlBody ?? '') }}
          />
        )}
      </Stack>
    ),
    [note?.author, note?.createdAt, note?.heading, note?.htmlBody]
  );

  if (!hasNoteData) {
    return null;
  }

  return (
    <StyledTooltip title={tooltipContent} enterDelay={500} placement="bottom-start" disableInteractive>
      <Typography
        sx={{
          fontSize: '12px',
          display: '-webkit-box',
          WebkitLineClamp: 2,
          WebkitBoxOrient: 'vertical',
          overflow: 'hidden',
          textOverflow: 'ellipsis',
          whiteSpace: 'normal',
          lineHeight: 1.3,
        }}
      >
        {displayText}
      </Typography>
    </StyledTooltip>
  );
};
