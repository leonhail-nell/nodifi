import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, TextField, Tooltip } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { TableActions } from './TableActions.component';

type Entity = {
  name: string;
  primaryContact: string;
  type: string;
  role: string;
  createdAt: string;
  updatedAt: string;
  isArchived: boolean;
};

export const OrganisationList = ({ searchable = false }: { searchable: boolean }) => {
  const columnHelper = createColumnHelper<Entity>();

  const data = [
    {
      name: 'Wine Brothers',
      primaryContact: 'Judy Thompson',
      type: 'Company',
      role: 'Introducer',
      createdAt: '01/01/2024 at 10:31am',
      updatedAt: '01/01/2024 at 10:31am',
      isArchived: true,
    },
    {
      name: 'Wine Brothers',
      primaryContact: 'Judy Thompson',
      type: 'Company',
      role: 'Introducer',
      createdAt: '01/01/2024 at 10:31am',
      updatedAt: '01/01/2024 at 10:31am',
      isArchived: false,
    },
    {
      name: 'Wine Brothers',
      primaryContact: 'Judy Thompson',
      type: 'Company',
      role: 'Introducer',
      createdAt: '01/01/2024 at 10:31am',
      updatedAt: '01/01/2024 at 10:31am',
      isArchived: true,
    },
  ];

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<Entity, any>[]>(
    () => [
      createSelectionColumn(),
      columnHelper.accessor('name', {
        header: 'Name',
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('primaryContact', {
        header: 'Primary Contactc',
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('type', {
        id: 'type',
        header: 'Type',
        size: 200,
        meta: {
          textOverflow: true,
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
      columnHelper.accessor('createdAt', {
        header: 'Created',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated',
        size: 200,
        cell: ({ row }) => (
          <Stack direction={'row'} spacing={2} alignItems={'center'} justifyContent={'space-between'}>
            {row.original.updatedAt}
            {row.original.isArchived ? (
              <Tooltip title={'Archived'} placement={'top'}>
                <Inventory2Outlined color={'warning'} fontSize={'small'} />
              </Tooltip>
            ) : (
              <Box />
            )}
          </Stack>
        ),
        meta: {
          textOverflow: true,
        },
      }),
      createActionsDisplayColumn({
        getMenuItems: (entity) => [
          {
            title: 'View',
            onClick: () => {
              console.log('View clicked:', entity);
            },
          },
          {
            title: 'Archive',
            onClick: () => {
              console.log('View clicked:', entity);
            },
          },
        ],
      }),
    ],
    [columnHelper]
  );

  return (
    <>
      {searchable && (
        <Stack direction={'row'} spacing={2} mb={2} paddingX={2}>
          <Box width={300}>
            <Autocomplete
              value={'Recently Viewed'}
              isOptionEqualToValue={(option, value) => value === option}
              options={['Recently Viewed', 'All Applications', 'My Applications']}
              renderInput={(params) => <TextField {...params} placeholder="Select" />}
            />
          </Box>
          <TextField
            fullWidth
            placeholder="Search this list"
            onChange={() => true}
            onKeyDown={(e) => e.key === 'Enter' && true}
            slotProps={{ input: { startAdornment: <SearchOutlined sx={{ color: 'text.secondary' }} /> } }}
          />
        </Stack>
      )}

      <NodifiTable data={data ?? []} columns={columns} />

      <TableActions
        primaryAction={{
          text: 'Edit',
          onClick: () => true,
          buttonProps: { variant: 'light', color: 'primary' },
        }}
        secondaryAction={{
          text: 'Archive',
          onClick: () => true,
          buttonProps: { variant: 'light', color: 'warning', startIcon: <Inventory2Outlined /> },
        }}
        tertiaryAction={{
          text: 'Bulk Edit',
          buttonProps: { variant: 'text', color: 'inherit' },
          onClick: () => false,
        }}
        itemsSelected={50}
        selectAllAction={{
          text: 'Select all 123,456 items',
          buttonProps: { variant: 'text', color: 'primary' },
          onClick: () => false,
        }}
      />
    </>
  );
};
