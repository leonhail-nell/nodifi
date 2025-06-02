import { Button, Stack, Typography } from '@mui/material';
import { ApplicationNote } from './ApplicationNote.component';

type ApplicationNoteListProps = {
  notes?: App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData[];
  showLoadMoreButton?: boolean;
  loadNextPage?: () => void;
  onClickMore: (note: App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData) => void;
  isLoading?: boolean;
};

export const ApplicationNoteList = ({
  notes = [],
  showLoadMoreButton = false,
  loadNextPage,
  onClickMore,
  isLoading,
}: ApplicationNoteListProps) => {
  return (
    <Stack
      sx={{
        paddingLeft: 2,
        paddingRight: 2,
        spacing: 1.5,
        overflow: 'auto',
        flexDirection: 'column-reverse',
        paddingTop: 2,
        '& > div:first-of-type': {
          marginBottom: 2,
        },
      }}
    >
      {notes.map((note) => (
        <ApplicationNote key={note.id} note={note} onClickMore={() => onClickMore(note)} />
      ))}

      <Stack justifyContent={'center'} alignItems={'center'} spacing={1}>
        {showLoadMoreButton ? (
          <Button size={'small'} variant={'light'} onClick={loadNextPage} loading={isLoading}>
            Load More
          </Button>
        ) : (
          <Typography variant={'small'}>There are no more messages.</Typography>
        )}
      </Stack>
    </Stack>
  );
};
