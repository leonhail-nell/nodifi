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
  useCreateOrganisationNote,
  useDeleteOrganisationNote,
  useGetOrganisationNotes,
  useModal,
  useNotifications,
  useUpdateOrganisationNote,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useState } from 'react';

const Notes = () => {
  const { organisation } = useValidatedParams(['organisation']);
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
  } = useGetOrganisationNotes(organisation);
  const { mutate: addOrganisationNote, isPending: isCreatingNote } = useCreateOrganisationNote();
  const { mutate: deleteOrganisationNote, isPending: isDeletingNote } = useDeleteOrganisationNote();
  const { mutate: updateOrganisationNote, isPending: isUpdatingNote } = useUpdateOrganisationNote();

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
      addOrganisationNote(
        {
          organisation,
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
    [addOrganisationNote, addNotification, handleCloseDrawer, organisation]
  );

  const handleUpdateNote = useCallback(
    (data: CreateOrEditNoteSchemaType) => {
      if (!selectedNote) return;

      updateOrganisationNote(
        {
          organisation,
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
    [addNotification, handleCloseDrawer, organisation, selectedNote, updateOrganisationNote]
  );

  const handleDeleteNote = useCallback(() => {
    if (!selectedNote) return;

    deleteOrganisationNote(
      {
        organisation,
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
  }, [addNotification, deleteOrganisationNote, handleCloseDrawer, organisation, selectedNote]);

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
