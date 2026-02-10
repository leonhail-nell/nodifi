import Add from '@mui/icons-material/Add';
import { Button } from '@mui/material';
import {
  CreateOrEditNoteDrawer,
  CreateOrEditNoteSchemaType,
  Modal,
  NotesTable,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCreateDealNote,
  useDeleteDealNote,
  useGetDealNotes,
  useModal,
  useNotifications,
  useUpdateDealNote,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useState } from 'react';

const Notes = () => {
  const { application } = useValidatedParams(['application']);
  const [open, close] = useModal(Modal.CreateOrEditOrganisationNoteDrawer);
  const [selectedNote, setSelectedNote] = useState<App.Crm.Data.Responses.NoteData>();
  const { addNotification } = useNotifications();

  const {
    items: notes,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
    isLoading,
    isError,
  } = useGetDealNotes(application);
  const { mutate: addDealNote, isPending: isCreatingNote } = useCreateDealNote();
  const { mutate: deleteDealNote, isPending: isDeletingNote } = useDeleteDealNote();
  const { mutate: updateDealNote, isPending: isUpdatingNote } = useUpdateDealNote();

  const handleSelectNote = useCallback(
    (note?: App.Crm.Data.Responses.NoteData) => {
      setSelectedNote(note);
      open();
    },
    [open]
  );

  const handleCloseDrawer = useCallback(() => {
    setSelectedNote(undefined);
    close();
  }, [close]);

  const handleCreateNote = useCallback(
    (data: CreateOrEditNoteSchemaType) => {
      addDealNote(
        {
          deal: application,
          data,
        },
        {
          onSuccess: () => {
            addNotification({
              title: 'Note Created Successfully',
              severity: 'success',
            });
            handleCloseDrawer();
          },
          onError: () => {
            addNotification({
              title: 'Failed to create a note',
              severity: 'error',
            });
          },
        }
      );
    },
    [addDealNote, addNotification, handleCloseDrawer, application]
  );

  const handleUpdateNote = useCallback(
    (data: CreateOrEditNoteSchemaType) => {
      if (!selectedNote) return;

      updateDealNote(
        {
          deal: application,
          note: selectedNote?.id,
          data,
        },
        {
          onSuccess: () => {
            addNotification({
              title: 'Note Updated Successfully',
              severity: 'success',
            });
            handleCloseDrawer();
          },
          onError: () => {
            addNotification({
              title: 'Failed to update a note',
              severity: 'error',
            });
          },
        }
      );
    },
    [addNotification, handleCloseDrawer, application, selectedNote, updateDealNote]
  );

  const handleDeleteNote = useCallback(() => {
    if (!selectedNote) return;

    deleteDealNote(
      {
        deal: application,
        note: selectedNote?.id,
      },
      {
        onSuccess: () => {
          addNotification({
            title: 'Note Deleted Successfully',
            severity: 'success',
          });
          handleCloseDrawer();
        },
        onError: () => {
          addNotification({
            title: 'Failed to delete a note',
            severity: 'error',
          });
        },
      }
    );
  }, [addNotification, deleteDealNote, handleCloseDrawer, application, selectedNote]);

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle
          variant={'flexible'}
          title={'Notes'}
          endAdornment={
            <Button
              variant={'light'}
              color={'primary'}
              startIcon={<Add fontSize={'small'} />}
              onClick={() => handleSelectNote(undefined)}
            >
              Note
            </Button>
          }
        />
      </PageHeader>
      <PageContent spacing={2}>
        <NotesTable
          notes={notes}
          fetchNextPage={fetchNextPage}
          hasNextPage={hasNextPage}
          isFetchingNextPage={isFetchingNextPage}
          isLoading={isLoading}
          isError={isError}
          onClickNote={handleSelectNote}
        />
        <CreateOrEditNoteDrawer
          note={selectedNote}
          onCreate={handleCreateNote}
          onDelete={handleDeleteNote}
          onUpdate={handleUpdateNote}
          onClose={handleCloseDrawer}
          isMutating={isCreatingNote || isUpdatingNote}
          isDeleting={isDeletingNote}
        />
      </PageContent>
    </PageContainer>
  );
};

export default Notes;
