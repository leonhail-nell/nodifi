import Add from '@mui/icons-material/Add';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Button, Chip, IconButton, Stack, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { getKindById } from '@nodifi/utils';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { NodifiTable } from '../../common/NodifiTable/NodifiTable.component';

type ContactDataType = {
  id: string;
  roles: string[];
  name: string;
  email: string;
  phone: string;
};

export const OrganisationContactsTable = () => {
  const applications = [
    {
      id: '1',
      roles: [NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.Guarantor],
      name: 'John Doe',
      email: 'john@email.com',
      phone: '0400 123 123',
    },
    {
      id: '1',
      roles: [NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.Guarantor],
      name: 'John Doe',
      email: 'john@email.com',
      phone: '0400 123 123',
    },
    {
      id: '1',
      roles: [NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.Guarantor],
      name: 'John Doe',
      email: 'john@email.com',
      phone: '0400 123 123',
    },
  ];
  const columnHelper = createColumnHelper<ContactDataType>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<ContactDataType, any>[]>(
    () => [
      columnHelper.accessor('name', {
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'} spacing={1}>
            <IconButton color={'grey'}>
              <PersonOutlineOutlined />
            </IconButton>
            <Typography variant="body2">{context.getValue()}</Typography>
          </Stack>
        ),
        header: 'Name',
        minSize: 150,
      }),
      columnHelper.accessor('roles', {
        header: 'Role Type',
        minSize: 200,
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'} spacing={1}>
            {context.getValue().map((value: string) => (
              <Chip key={value} label={getKindById(NodifiEnumKindsPart, value).name} variant="info" size="small" />
            ))}
          </Stack>
        ),
      }),

      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 100,
      }),
      columnHelper.accessor('email', {
        header: 'Email',
        size: 150,
      }),
    ],
    [columnHelper]
  );

  return (
    <Stack spacing={2}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Related Applications</Typography>
        <Button variant={'text'} color={'info'} startIcon={<Add />}>
          Contact
        </Button>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'related-applications-table',
          },
        }}
        data={applications}
        columns={columns}
        rowConfig={{ onClickRow: () => {} }}
      />
    </Stack>
  );
};
