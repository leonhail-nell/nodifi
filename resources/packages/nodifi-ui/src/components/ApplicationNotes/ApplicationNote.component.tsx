import { Box, Button, Stack, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useEffect, useRef, useState } from 'react';
import { DateFormat } from '../../constants';
import { useWindowSize } from '../../hooks';

type ApplicationNoteProps = {
  note: App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData;
  onClickMore: () => void;
};

export const ApplicationNote = ({ note, onClickMore }: ApplicationNoteProps) => {
  const messageRef = useRef<HTMLDivElement>(null);
  const [isOverflowing, setIsOverflowing] = useState(false);
  const { width } = useWindowSize();

  useEffect(() => {
    const element = messageRef.current;

    if (element) {
      setIsOverflowing(element.scrollHeight > element.clientHeight);
    }
  }, [note.message, width]);

  return (
    <Stack
      bgcolor={(theme) => theme.palette.grey['200']}
      borderRadius={2}
      sx={{ padding: 1.5, flexShrink: 0 }}
      spacing={0.5}
    >
      {note.subject && <Typography variant={'body2'}>{note.subject}</Typography>}
      <Box
        ref={messageRef}
        sx={{
          display: '-webkit-box',
          WebkitLineClamp: 6,
          WebkitBoxOrient: 'vertical',
          overflow: 'hidden',
          maxHeight: '130px',
        }}
      >
        <Typography whiteSpace={'pre-line'}>{note.message}</Typography>
      </Box>

      {isOverflowing && (
        <Box>
          <Button size={'small'} color={'info'} sx={{ minWidth: '0px' }} onClick={onClickMore}>
            More
          </Button>
        </Box>
      )}

      <Stack>
        <Typography variant={'small'}>
          {note.createdAt ? format(note.createdAt, DateFormat.DAY_MONTH_YEAR_TIME) : 'Unknown date'}
        </Typography>
        <Typography variant={'small'}>{note.createdBy}</Typography>
      </Stack>
    </Stack>
  );
};
