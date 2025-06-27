import { Stack, Typography } from '@mui/material';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';

type ApplicationNoteExtendedViewProps = {
  note?: App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData;
};

export const ApplicationNoteDetails = ({ note }: ApplicationNoteExtendedViewProps) => {
  if (!note) {
    return <Typography color={'text.secondary'}>No note selected</Typography>;
  }

  return (
    <Stack spacing={3}>
      <Typography color={'text.secondary'} variant={'small'}>
        {note.createdAt ? format(note.createdAt, DateFormat.DAY_MONTH_YEAR_TIME) : 'Unknown date'} by {note.createdBy}
      </Typography>

      {note.subject && <Typography variant={'body2'}>{note.subject}</Typography>}

      <Typography whiteSpace={'pre-line'}>{note.message}</Typography>
    </Stack>
  );
};
