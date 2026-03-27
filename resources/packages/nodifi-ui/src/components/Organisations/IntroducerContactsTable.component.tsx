import Add from '@mui/icons-material/Add';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Button, Chip, Stack, Typography } from '@mui/material';
import { AddIntroducerDrawer } from '@nodifi/ui/src/components/Organisations/AddIntroducerDrawer.component';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { DateFormat, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { ContactLink } from '../common/ContactLink.component';
import { IconTile } from '../common/IconTile.component';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

interface IntroducerContactsTableProps {
  contacts?: App.Crm.Organisations.Data.Responses.OrganisationIntroducerContactRowData[];
  isLoading?: boolean;
  onViewContact?: (individualId: string, userId: string) => void;
  showAddIntroducerContact?: boolean;
}

export const IntroducerContactsTable = ({
  contacts = [],
  isLoading,
  onViewContact,
  showAddIntroducerContact = true,
}: IntroducerContactsTableProps) => {
  const [openAddIntroducerDrawer] = useModal(Modal.AddIntroducerDrawer);

  const columnHelper = createColumnHelper<App.Crm.Organisations.Data.Responses.OrganisationIntroducerContactRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Organisations.Data.Responses.OrganisationIntroducerContactRowData, any>[]>(
    () => [
      columnHelper.accessor('name', {
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'} spacing={1}>
            <IconTile
              icon={PersonOutlineOutlined}
              bgColour={'grey.200'}
              iconColour={'primary'}
              width={'32px'}
              height={'32px'}
              iconSize="small"
            />
            <Typography variant="body2">{context.getValue()}</Typography>
          </Stack>
        ),
        header: 'Name',
        minSize: 260,
      }),
      columnHelper.accessor('roles', {
        header: 'Role Type',
        minSize: 180,
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'} spacing={1}>
            {context.getValue().map((value: string) => (
              <Chip key={value} label={value} variant="info" size="small" />
            ))}
          </Stack>
        ),
      }),
      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 100,
        cell: (context) =>
          !context.getValue() ? (
            <Typography>—</Typography>
          ) : (
            <ContactLink
              noWrap
              href={`tel:${context.getValue()}`}
              onClick={(e) => e.stopPropagation()}
              value={formatPhoneWithPattern(context.getValue())}
            />
          ),
      }),
      columnHelper.accessor('email', {
        header: 'Email',
        size: 260,
        cell: (context) =>
          !context.getValue() ? (
            <Typography>—</Typography>
          ) : (
            <ContactLink
              noWrap
              href={`mailto:${context.getValue()}`}
              onClick={(e) => e.stopPropagation()}
              value={context.getValue()}
            />
          ),
      }),
      columnHelper.accessor('numberOfReferrals', {
        header: 'Referrals',
        size: 60,
      }),
      columnHelper.accessor('lastReferralDate', {
        header: 'Last Referral Date',
        size: 160,
        cell: (context) => {
          return (
            <Typography variant="small" noWrap>
              {context.getValue() ? format(new Date(context.getValue()), DateFormat.DAY_MONTH_YEAR_TIME) : '-'}
            </Typography>
          );
        },
      }),
    ],
    [columnHelper]
  );

  return (
    <Stack spacing={1}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Introducer Contacts</Typography>
        {showAddIntroducerContact && (
          <Button variant={'text'} color={'info'} startIcon={<Add />} onClick={openAddIntroducerDrawer}>
            Introducer Contact
          </Button>
        )}
      </Stack>
      <NodifiTable
        isLoading={isLoading}
        data={contacts}
        columns={columns}
        rowConfig={{
          onClickRow: (row: App.Crm.Organisations.Data.Responses.OrganisationIntroducerContactRowData) =>
            onViewContact?.(row.individualId, row.id),
        }}
      />
      <AddIntroducerDrawer />
    </Stack>
  );
};
