import Add from '@mui/icons-material/Add';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Button, Chip, IconButton, Stack, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { getKindById } from '@nodifi/utils';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { NodifiTable } from '../../common/NodifiTable/NodifiTable.component';
import { AddIntroducerDrawer } from './AddIntroducerDrawer.component';

type ContactDataType = {
  id: string;
  name: string;
  roles: string[];
  phone: string;
  email: string;
  referrals: string;
  lastReferralDate: string;
};

export const IntroducerContactsTable = () => {
  const [openAddIntroducerDrawer] = useModal(Modal.AddIntroducerDrawer);
  const applications = [
    {
      id: '1',
      roles: [NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.Guarantor],
      name: 'John Doe',
      email: 'john@email.com',
      phone: '0400 123 123',
      referrals: '5',
      lastReferralDate: '2023-10-01',
    },
    {
      id: '1',
      roles: [NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.Guarantor],
      name: 'John Doe',
      email: 'john@email.com',
      phone: '0400 123 123',
      referrals: '53',
      lastReferralDate: '2023-10-01',
    },
    {
      id: '1',
      roles: [NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.Guarantor],
      name: 'John Doe',
      email: 'john@email.com',
      phone: '0400 123 123',
      referrals: '15',
      lastReferralDate: '2023-10-01',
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
      columnHelper.accessor('referrals', {
        header: 'Referrals',
        size: 150,
      }),
      columnHelper.accessor('lastReferralDate', {
        header: 'Last Referral Date',
        size: 150,
      }),
    ],
    [columnHelper]
  );

  return (
    <Stack spacing={1}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Introducer Contacts</Typography>
        <Button variant={'text'} color={'info'} startIcon={<Add />} onClick={openAddIntroducerDrawer}>
          Introducer Contact
        </Button>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'introducer-contacts-table',
          },
        }}
        data={applications}
        columns={columns}
        rowConfig={{ onClickRow: () => {} }}
      />
      <AddIntroducerDrawer />
    </Stack>
  );
};
