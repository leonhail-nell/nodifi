import MessageOutlined from '@mui/icons-material/MessageOutlined';
import { Box, Button, Stack } from '@mui/material';
import { useCallback, useState } from 'react';
import { Modal } from '../../constants';
import { useModal, usePaginatedApplicationNotes } from '../../hooks';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { ApplicationNoteDetails } from './ApplicationNoteDetails.component';
import { ApplicationNoteList } from './ApplicationNoteList.component';

type MobileApplicationNotesProps = {
  applicationId: string;
};

export const MobileApplicationNotes = ({ applicationId }: MobileApplicationNotesProps) => {
  const [rowsPerPage, setRowsPerPage] = useState(15);
  const { data, hasNextPage, isFetching } = usePaginatedApplicationNotes(1, rowsPerPage, applicationId);
  const [note, setNote] = useState<App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData>();
  const [open, close, isOpen] = useModal(Modal.ApplicationNoteDrawer);

  const handleLoadNextPage = useCallback(() => {
    setRowsPerPage((prev) => prev + 5);
  }, []);

  const handleClickMore = useCallback(
    (note: App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData) => {
      setNote(note);
      open();
    },
    [open]
  );

  const handleClose = useCallback(() => {
    close();

    setTimeout(() => {
      setRowsPerPage(10);
      setNote(undefined);
    }, 0);
  }, [close]);

  const handleBack = useCallback(() => {
    setNote(undefined);
  }, []);

  return (
    <>
      <Box>
        <Button variant={'light'} onClick={open} startIcon={<MessageOutlined />}>
          Recent Activity
        </Button>
      </Box>

      <BaseDrawer
        open={isOpen}
        title={'Recent Activity'}
        onClose={handleClose}
        primaryAction={{
          text: 'Close',
          buttonProps: {
            variant: 'light',
          },
          onClick: handleClose,
        }}
        slotProps={{
          paper: {
            sx: { overflow: 'hidden', width: { xs: '100%' } },
          },
        }}
        disableContentContainer
      >
        {note ? (
          <Stack spacing={2} paddingX={2} flexGrow={1}>
            <Box>
              <Button variant="light" onClick={handleBack}>
                Back
              </Button>
            </Box>

            <ApplicationNoteDetails note={note} />
          </Stack>
        ) : (
          <Box sx={{ height: '100%', overflow: 'auto' }}>
            <ApplicationNoteList
              notes={data?.data}
              onClickMore={handleClickMore}
              showLoadMoreButton={hasNextPage}
              loadNextPage={handleLoadNextPage}
              isLoading={isFetching}
            />
          </Box>
        )}
      </BaseDrawer>
    </>
  );
};
