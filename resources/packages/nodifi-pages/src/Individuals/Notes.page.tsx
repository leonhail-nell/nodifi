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
  useCreateIndividualNote,
  useDeleteIndividualNote,
  useGetIndividualNotes,
  useModal,
  useNotifications,
  useUpdateIndividualNote,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useState } from 'react';

const Notes = () => {
  const { individual } = useValidatedParams(['individual']);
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
  } = useGetIndividualNotes(individual);
  const { mutate: addIndividualNote, isPending: isCreatingNote } = useCreateIndividualNote();
  const { mutate: deleteIndividualNote, isPending: isDeletingNote } = useDeleteIndividualNote();
  const { mutate: updateIndividualNote, isPending: isUpdatingNote } = useUpdateIndividualNote();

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
      addIndividualNote(
        {
          individual,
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
    [addIndividualNote, addNotification, handleCloseDrawer, individual]
  );

  const handleUpdateNote = useCallback(
    (data: CreateOrEditNoteSchemaType) => {
      if (!selectedNote) return;

      updateIndividualNote(
        {
          individual,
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
    [addNotification, handleCloseDrawer, individual, selectedNote, updateIndividualNote]
  );

  const handleDeleteNote = useCallback(() => {
    if (!selectedNote) return;

    deleteIndividualNote(
      {
        individual,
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
  }, [addNotification, deleteIndividualNote, handleCloseDrawer, individual, selectedNote]);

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
