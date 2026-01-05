import AddOutlinedIcon from '@mui/icons-material/AddOutlined';
import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useCallback, useMemo, useState } from 'react';
import { Modal } from '../../constants';
import { useModal } from '../../hooks';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { AddRelatedContactDrawer } from '../Deals/RelatedContactDrawer/AddRelatedContactDrawer.component';
import { EditRelatedContactDrawer } from '../Deals/RelatedContactDrawer/EditRelatedContactDrawer.component';

type Person = {
  id: number;
  name: string;
  role: string;
  category: string;
  phone: string;
  email: string;
  isBusiness?: boolean;
};

export const SummaryContactsTable = ({ data }: { data: Person[] }) => {
  const [selectedContact, setSelectedContact] = useState<
    App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData | null
  >(null);
  const [openAddRelatedContactDrawer] = useModal(Modal.AddRelatedContactDrawer);
  const [openEditRelatedContactDrawer] = useModal(Modal.EditRelatedContactDrawer);
  const columnHelper = createColumnHelper<Person>();

  const handleClickContact = useCallback(
    (person: unknown) => {
      setSelectedContact(
        person as App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData
      );
      openEditRelatedContactDrawer();
    },
    [setSelectedContact, openEditRelatedContactDrawer]
  );

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<Person, any>[]>(
    () => [
      columnHelper.accessor('name', {
        header: 'Name',
        cell: ({ row }) => (
          <Stack direction={'row'} spacing={1} alignContent={'center'}>
            {row.original?.isBusiness ? (
              <BusinessOutlined fontSize={'small'} />
            ) : (
              <PersonOutlineOutlined fontSize={'small'} />
            )}
            <Typography noWrap>{row.original?.name}</Typography>
          </Stack>
        ),
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('role', {
        id: 'Role',
        header: 'Role',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('email', {
        header: 'Email',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('category', {
        header: 'Category',
      }),
      createActionsDisplayColumn({
        getMenuItems: (entity) =>
          entity.category === 'Related Contacts'
            ? [
                {
                  title: 'View',
                  onClick: () => {
                    handleClickContact(entity);
                  },
                },
              ]
            : [],
      }),
    ],
    [columnHelper, handleClickContact]
  );

  return (
    <>
      <NodifiTable
        data={data ?? []}
        columns={columns}
        groupingConfig={{
          columnIds: ['category'],
          expanded: true,
          renderGroupRow: ({ row }) => (
            <Stack
              direction="row"
              spacing={2}
              alignItems="center"
              justifyContent={'space-between'}
              sx={{ width: '100%' }}
            >
              <Typography>{row.original.category}</Typography>
              {row.original.category === 'Related Contacts' && (
                <Button
                  size="small"
                  variant="text"
                  sx={{ paddingTop: 0, paddingBottom: 0 }}
                  onClick={() => openAddRelatedContactDrawer()}
                  startIcon={<AddOutlinedIcon />}
                >
                  Contact
                </Button>
              )}
            </Stack>
          ),
        }}
      />
      <EditRelatedContactDrawer contact={selectedContact} />
      <AddRelatedContactDrawer />
    </>
  );
};
