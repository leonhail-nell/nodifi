import { ActionsMenu, DeleteDialog, PageLoader } from '@/components';
import { Modal } from '@/constants';
import { useDeleteKeyContact, useKeyContact, useModal } from '@/hooks';
import { Add, Delete, Edit } from '@mui/icons-material';
import { Button, Stack, Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { memo, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const KeyContactTable = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const [setOpen, setClose, isOpen] = useModal(Modal.KeyContactDeleteDialog);
  const [selectedKeyContact, setSelectedKeyContact] = useState<App.Data.Applications.RoleData>();
  const {
    data: keyContacts,
    isLoading: isKeyContactsLoading,
    isSuccess: isKeyContactsSuccess,
    isError: isKeyContactsError,
  } = useKeyContact(application);
  const deleteKeyContact = useDeleteKeyContact();

  const handleClickOpen = (contact: App.Data.Applications.RoleData) => {
    setSelectedKeyContact(contact);
    setOpen();
  };

  const handleDelete = useCallback(() => {
    deleteKeyContact.mutate(selectedKeyContact?.key);
    setSelectedKeyContact(undefined);
    setClose();
  }, [setClose, setSelectedKeyContact, selectedKeyContact, deleteKeyContact]);

  const KeyContactRow = memo(({ row }: { row: App.Data.Applications.RoleData }) => {
    const referenceActions = useMemo(() => {
      return [
        {
          icon: Edit,
          title: 'Edit',
          onClick: () => navigate(`/enquiry/${application}/key-contact/${row.key}/edit`),
        },
        {
          icon: Delete,
          title: 'Delete',
          onClick: () => handleClickOpen(row),
        },
      ];
    }, [row]);

    return (
      <TableRow>
        <TableCell>
          <Typography>{row.kind?.name}</Typography>
        </TableCell>
        <TableCell>
          <Typography>{row.title}</Typography>
        </TableCell>
        <TableCell>
          <Typography>{row.primaryDetail}</Typography>
        </TableCell>
        <TableCell>
          <Typography>{row.secondaryDetail}</Typography>
        </TableCell>
        <TableCell size="small" width={60}>
          <ActionsMenu actions={referenceActions} />
        </TableCell>
      </TableRow>
    );
  });

  return (
    <>
      <Stack direction="row" justifyContent="space-between" alignItems="center" mb={4}>
        <Typography variant="h4">Key Contacts</Typography>
        <Button
          key="Contact"
          data-testid="page-contact-button"
          variant="light"
          color="primary"
          startIcon={<Add fontSize="small" />}
          onClick={() => navigate(`/enquiry/${application}/key-contact/create`)}
        >
          Contact
        </Button>
      </Stack>

      <Table data-testid="key-contacts-table">
        <TableHead>
          <TableRow>
            <TableCell>Role</TableCell>
            <TableCell>Name</TableCell>
            <TableCell>Mobile</TableCell>
            <TableCell>Email</TableCell>
            <TableCell></TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {isKeyContactsLoading && (
            <TableRow>
              <TableCell colSpan={12} align="center">
                <PageLoader isLoading />
              </TableCell>
            </TableRow>
          )}

          {isKeyContactsError && (
            <TableRow>
              <TableCell colSpan={12} align="center">
                <Typography>Unable to fetch key contacts at this time</Typography>
              </TableCell>
            </TableRow>
          )}

          {isKeyContactsSuccess && !keyContacts.length && (
            <TableRow>
              <TableCell colSpan={12}>
                <Typography>No key contacts found.</Typography>
              </TableCell>
            </TableRow>
          )}

          {isKeyContactsSuccess &&
            !!keyContacts.length &&
            keyContacts.map((contact) => <KeyContactRow row={contact} />)}
        </TableBody>
      </Table>
      <DeleteDialog
        title="Delete Key Contact"
        onCancel={() => setClose()}
        onClose={() => setClose()}
        onDelete={handleDelete}
        open={isOpen}
      >
        <Stack spacing={4}>
          <Typography>Are you sure you want to delete the key contact {selectedKeyContact?.title}?</Typography>
          <Typography color={'text.secondary'}>
            <strong>Please Note. </strong> The contact will not be deleted from discovery if they are listed under a
            business entity.
          </Typography>
        </Stack>
      </DeleteDialog>
    </>
  );
};
