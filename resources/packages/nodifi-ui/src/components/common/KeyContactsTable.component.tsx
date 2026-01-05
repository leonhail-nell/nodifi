import Add from '@mui/icons-material/Add';
import OpenInNewOutlinedIcon from '@mui/icons-material/OpenInNewOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import RemoveCircleOutlineOutlinedIcon from '@mui/icons-material/RemoveCircleOutlineOutlined';
import StarOutlinedIcon from '@mui/icons-material/StarOutlined';
import { Button, Chip, IconButton, Stack, Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

export const KeyContactsTable = ({
  contacts = [],
}: {
  contacts: App.Crm.Organisations.Data.Responses.KeyContactRowData[];
}) => {
  const columnHelper = createColumnHelper<App.Crm.Organisations.Data.Responses.KeyContactRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Organisations.Data.Responses.KeyContactRowData, any>[]>(
    () => [
      columnHelper.accessor('name', {
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'} spacing={1}>
            <IconButton color={'grey'}>
              <PersonOutlineOutlined />
            </IconButton>
            <Typography variant="body2">{context.getValue()}</Typography>
            {context.row.original.isPrimary && <Chip label={'Primary Contact'} variant="info" size="small" />}
          </Stack>
        ),
        header: 'Name',
        size: 400,
      }),
      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 100,
      }),
      columnHelper.accessor('email', {
        header: 'Email',
        size: 150,
      }),
      createActionsDisplayColumn({
        getMenuItems: () => [
          {
            title: 'View Contact',
            onClick: () => {},
            icon: OpenInNewOutlinedIcon,
          },
          {
            title: 'Set as Primary Contact',
            onClick: () => {},
            icon: StarOutlinedIcon,
          },
          {
            title: 'Remove',
            onClick: () => {},
            icon: RemoveCircleOutlineOutlinedIcon,
          },
        ],
      }),
    ],
    [columnHelper]
  );

  return (
    <Stack spacing={1}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Key Contacts</Typography>
        <Button variant={'text'} color={'info'} startIcon={<Add />}>
          Contact
        </Button>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'key-contacts-table',
          },
        }}
        data={contacts}
        columns={columns}
        rowConfig={{ onClickRow: () => {} }}
      />
    </Stack>
  );
};
