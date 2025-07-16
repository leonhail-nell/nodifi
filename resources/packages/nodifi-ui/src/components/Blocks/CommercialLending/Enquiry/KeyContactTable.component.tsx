import Add from '@mui/icons-material/Add';
import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import { Button, Stack, Table, TableBody, TableCell, TableRow, Typography } from '@mui/material';
import { orderBy } from 'lodash';
import { memo, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { Modal } from '../../../../constants';
import { useDeleteKeyContact, useModal } from '../../../../hooks';
import { useNotifications } from '../../../../providers/NotificationsProvider';
import { Order, PropertyPath } from '../../../../types';
import { ActionsMenu } from '../../../common/ActionsMenu.component';
import { DeleteDialog } from '../../../common/DeleteDialog.component';
import { PageLoader } from '../../../common/Page/PageLoader';
import { SortableHeadCell, SortableTableHead } from '../../../common/SortableTableHead.component';

export interface KeyContactTableProps {
  keyContacts: App.ApplicationForms.Enquiry.Data.Responses.KeyContactData[];
  isKeyContactsSuccess?: boolean;
  isKeyContactsLoading?: boolean;
}

export const KeyContactTable = ({ keyContacts, isKeyContactsLoading, isKeyContactsSuccess }: KeyContactTableProps) => {
  const { application } = useParams();
  const navigate = useNavigate();
  const [setOpen, setClose, isOpen] = useModal(Modal.KeyContactDeleteDialog);
  const { addNotification } = useNotifications();

  const [selectedKeyContact, setSelectedKeyContact] =
    useState<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData>();
  const [order, setOrder] = useState<Order>('asc');
  const [orderKey, setOrderKey] =
    useState<PropertyPath<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData>>('personalDetails.fullName');

  const deleteKeyContact = useDeleteKeyContact();

  const handleRequestSort = (
    _event: React.MouseEvent<unknown>,
    property: PropertyPath<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData>
  ) => {
    const isAsc = orderKey === property && order === 'asc';
    setOrder(isAsc ? 'desc' : 'asc');
    setOrderKey(property);
  };

  const handleClickOpen = (contact: App.ApplicationForms.Enquiry.Data.Responses.KeyContactData) => {
    setSelectedKeyContact(contact);
    setOpen();
  };

  const handleDelete = useCallback(() => {
    if (!selectedKeyContact?.id || !application) {
      return addNotification({
        title: 'Application Id or Key Contact Id not found',
        severity: 'error',
      });
    }

    deleteKeyContact.mutate(
      { id: selectedKeyContact.id, application },
      {
        onSuccess: () => {
          setSelectedKeyContact(undefined);
          setClose();
        },
      }
    );
  }, [selectedKeyContact?.id, application, deleteKeyContact, addNotification, setClose]);

  const headCells: SortableHeadCell<PropertyPath<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData>>[] = [
    {
      id: 'commercialRole',
      label: 'Role',
      sortable: true,
    },
    {
      id: 'personalDetails.fullName',
      label: 'Name',
      sortable: true,
    },
    {
      id: 'personalDetails.phone',
      label: 'Mobile',
      sortable: true,
    },
    {
      id: 'personalDetails.email',
      label: 'Email',
      sortable: true,
    },
    {
      label: '',
    },
  ];

  const handleAddContact = useCallback(() => navigate('./key-contacts/create'), [navigate]);
  const handleEditContact = useCallback(
    (contactId: string) => navigate(`./key-contacts/${contactId}/edit`),
    [navigate]
  );

  const sortedRows = useMemo(() => orderBy(keyContacts, orderKey, order), [keyContacts, orderKey, order]);

  const KeyContactRow = memo(({ row }: { row: App.ApplicationForms.Enquiry.Data.Responses.KeyContactData }) => {
    const {
      id,
      commercialRole,
      personalDetails: { fullName, phone, email },
    } = row;

    const referenceActions = useMemo(() => {
      return [
        {
          icon: Edit,
          title: 'Edit',
          onClick: () => handleEditContact(id),
        },
        {
          icon: Delete,
          title: 'Delete',
          onClick: () => handleClickOpen(row),
        },
      ];
    }, [row, id]);

    return (
      <TableRow onClick={() => handleEditContact(id)}>
        <TableCell>
          <Typography>{commercialRole}</Typography>
        </TableCell>
        <TableCell>
          <Typography>{fullName}</Typography>
        </TableCell>
        <TableCell>
          <Typography>{phone}</Typography>
        </TableCell>
        <TableCell>
          <Typography>{email}</Typography>
        </TableCell>
        <TableCell size={'small'} width={60}>
          <ActionsMenu actions={referenceActions} />
        </TableCell>
      </TableRow>
    );
  });

  return (
    <>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Key Contacts</Typography>

        <Button
          key={'Contact'}
          variant={'light'}
          color={'primary'}
          startIcon={<Add fontSize={'small'} />}
          data-testid={'page-contact-button'}
          onClick={handleAddContact}
        >
          Contact
        </Button>
      </Stack>

      <Table data-testid={'key-contacts-table'}>
        <SortableTableHead
          order={order}
          orderKey={orderKey}
          onRequestSort={handleRequestSort}
          headCells={headCells}
          selectable={false}
        />
        <TableBody>
          {isKeyContactsLoading && (
            <TableRow data-testid={'key-contacts-table-row'}>
              <TableCell colSpan={12} align={'center'}>
                <PageLoader isLoading />
              </TableCell>
            </TableRow>
          )}

          {isKeyContactsSuccess && !keyContacts.length && (
            <TableRow>
              <TableCell colSpan={12}>
                <Typography align={'center'}>No key contacts found.</Typography>
              </TableCell>
            </TableRow>
          )}

          {isKeyContactsSuccess &&
            !!keyContacts.length &&
            sortedRows.map((contact) => <KeyContactRow key={contact.id} row={contact} />)}
        </TableBody>
      </Table>
      <DeleteDialog
        title={'Delete Key Contact'}
        onCancel={setClose}
        onClose={setClose}
        onDelete={handleDelete}
        open={isOpen}
      >
        <Stack spacing={4}>
          <Typography>
            Are you sure you want to delete the key contact {selectedKeyContact?.personalDetails?.fullName}?
          </Typography>
          <Typography color={'text.secondary'}>
            <strong>Please Note. </strong> The contact will not be deleted from discovery if they are listed under a
            business entity.
          </Typography>
        </Stack>
      </DeleteDialog>
    </>
  );
};
