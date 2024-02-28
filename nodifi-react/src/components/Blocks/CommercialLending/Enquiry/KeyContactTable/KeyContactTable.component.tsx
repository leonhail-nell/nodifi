import { ActionsMenu, DeleteDialog, Order, PageLoader, SortableHeadCell, SortableTableHead } from '@/components';
import { Modal } from '@/constants';
import { useDeleteKeyContact, useModal } from '@/hooks';
import { PropertyPath } from '@/types';
import { Add, Delete, Edit } from '@mui/icons-material';
import { Button, Stack, Table, TableBody, TableCell, TableRow, Typography } from '@mui/material';
import { orderBy } from 'lodash';
import { memo, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export interface KeyContactTableProps {
  keyContacts: App.Data.Applications.RoleData[];
  isKeyContactsLoading?: boolean;
  isKeyContactsError?: boolean;
  isKeyContactsSuccess?: boolean;
}

export const KeyContactTable = ({
  keyContacts,
  isKeyContactsError,
  isKeyContactsLoading,
  isKeyContactsSuccess,
}: KeyContactTableProps) => {
  const { application } = useParams();
  const navigate = useNavigate();
  const [setOpen, setClose, isOpen] = useModal(Modal.KeyContactDeleteDialog);

  const [selectedKeyContact, setSelectedKeyContact] = useState<Omit<App.Data.Applications.RoleData, 'children'>>();
  const [order, setOrder] = useState<Order>('asc');
  const [orderKey, setOrderKey] = useState<PropertyPath<Omit<App.Data.Applications.RoleData, 'children'>>>('title');

  const deleteKeyContact = useDeleteKeyContact(application);

  const handleRequestSort = (
    _event: React.MouseEvent<unknown>,
    property: PropertyPath<Omit<App.Data.Applications.RoleData, 'children'>>
  ) => {
    const isAsc = orderKey === property && order === 'asc';
    setOrder(isAsc ? 'desc' : 'asc');
    setOrderKey(property);
  };

  const handleClickOpen = (contact: Omit<App.Data.Applications.RoleData, 'children'>) => {
    setSelectedKeyContact(contact);
    setOpen();
  };

  const handleDelete = useCallback(() => {
    deleteKeyContact.mutate(selectedKeyContact?.key);
    setSelectedKeyContact(undefined);
    setClose();
  }, [setClose, setSelectedKeyContact, selectedKeyContact, deleteKeyContact]);

  const headCells: SortableHeadCell<Omit<App.Data.Applications.RoleData, 'children'>>[] = [
    {
      id: 'kind.name',
      label: 'Role',
    },
    {
      id: 'title',
      label: 'Name',
    },
    {
      id: 'primaryDetail',
      label: 'Mobile',
    },
    {
      id: 'secondaryDetail',
      label: 'Email',
    },
    {
      label: '',
    },
  ];

  const sortedRows = useMemo(() => orderBy(keyContacts, orderKey, order), [keyContacts, orderKey, order]);

  const KeyContactRow = memo(({ row }: { row: Omit<App.Data.Applications.RoleData, 'children'> }) => {
    const referenceActions = useMemo(() => {
      return [
        {
          icon: Edit,
          title: 'Edit',
          onClick: () => navigate(`/application/${application}/enquiry/key-contacts/${row.key}/edit`),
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
          data-testid={'page-contact-button'}
          variant={'light'}
          color={'primary'}
          startIcon={<Add fontSize={'small'} />}
          onClick={() => navigate(`/application/${application}/enquiry/key-contacts/create`)}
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
            <TableRow>
              <TableCell colSpan={12} align={'center'}>
                <PageLoader isLoading />
              </TableCell>
            </TableRow>
          )}

          {isKeyContactsError && (
            <TableRow>
              <TableCell colSpan={12} align={'center'}>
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

          {isKeyContactsSuccess && !!keyContacts.length && sortedRows.map((contact) => <KeyContactRow row={contact} />)}
        </TableBody>
      </Table>
      <DeleteDialog
        title={'Delete Key Contact'}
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
