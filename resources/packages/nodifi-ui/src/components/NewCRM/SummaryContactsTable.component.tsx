import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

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
  const columnHelper = createColumnHelper<Person>();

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
        getMenuItems: (entity) => [
          {
            title: 'View',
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
    <NodifiTable
      data={data ?? []}
      columns={columns}
      groupingConfig={{
        columnIds: ['category'],
        expanded: true,
        renderGroupRow: ({ groupValue, row }) => (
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
                onClick={(e) => {
                  e.stopPropagation();
                  console.log('Clicked:', groupValue);
                }}
              >
                Add Contact
              </Button>
            )}
          </Stack>
        ),
      }}
    />
  );
};
