import Add from '@mui/icons-material/Add';
import OpenInNewOutlinedIcon from '@mui/icons-material/OpenInNewOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import RemoveCircleOutlineOutlinedIcon from '@mui/icons-material/RemoveCircleOutlineOutlined';
import StarOutlinedIcon from '@mui/icons-material/StarOutlined';
import { Button, Chip, Stack, Typography } from '@mui/material';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { IconTile } from '../common/IconTile.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { ContactLink } from './ContactLink.component';

interface KeyContactsTableProps {
  contacts: App.Crm.Organisations.Data.Responses.KeyContactRowData[];
  isLoading?: boolean;
  onAddContact?: () => void;
  onViewContact?: (contactId: string) => void;
  onSetPrimaryContact?: (contactId: string) => void;
  onRemoveContact?: (contactId: string) => void;
}

export const KeyContactsTable = ({
  contacts = [],
  isLoading,
  onAddContact,
  onViewContact,
  onSetPrimaryContact,
  onRemoveContact,
}: KeyContactsTableProps) => {
  const columnHelper = createColumnHelper<App.Crm.Organisations.Data.Responses.KeyContactRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Organisations.Data.Responses.KeyContactRowData, any>[]>(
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
            {context.row.original.isPrimary && <Chip label={'Primary Contact'} variant="info" size="small" />}
          </Stack>
        ),
        header: 'Name',
        size: 520,
      }),
      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 120,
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
        size: 300,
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
      createActionsDisplayColumn({
        getMenuItems: (contact) => [
          {
            title: 'View Contact',
            onClick: () => onViewContact?.(contact.id),
            icon: OpenInNewOutlinedIcon,
          },
          {
            title: 'Set as Primary Contact',
            onClick: () => onSetPrimaryContact?.(contact.id),
            icon: StarOutlinedIcon,
          },
          {
            title: 'Remove',
            onClick: () => onRemoveContact?.(contact.id),
            icon: RemoveCircleOutlineOutlinedIcon,
          },
        ],
      }),
    ],
    [columnHelper, onViewContact, onSetPrimaryContact, onRemoveContact]
  );

  return (
    <Stack spacing={1}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Key Contacts</Typography>
        <Button variant={'text'} color={'info'} startIcon={<Add />} onClick={onAddContact}>
          Contact
        </Button>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'key-contacts-table',
          },
        }}
        isLoading={isLoading}
        data={contacts}
        columns={columns}
        rowConfig={{ onClickRow: (row) => onViewContact?.(row.id) }}
      />
    </Stack>
  );
};
