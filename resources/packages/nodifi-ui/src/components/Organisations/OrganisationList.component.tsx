import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, TextField, Tooltip, Typography } from '@mui/material';
import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { DateFormat, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { TableActions } from '../NewCRM/TableActions.component';
import { ArchiveOrganisationDialog } from './ArchiveOrganisationDialog.component';

interface OrganisationListProps {
  searchable: boolean;
  organisations?: App.Crm.Organisations.Data.Responses.OrganisationRowData[];
  isFetching?: boolean;
  onSearch?: (searchTerm: string) => void;
}

export const OrganisationList = ({
  searchable = false,
  organisations = [],
  isFetching,
  onSearch,
}: OrganisationListProps) => {
  const navigate = useNavigate();
  const [searchValue, setSearchValue] = useState('');
  const [selectedOrganisation, setSelectedOrganisation] =
    useState<App.Crm.Organisations.Data.Responses.OrganisationRowData>();
  const columnHelper = createColumnHelper<App.Crm.Organisations.Data.Responses.OrganisationRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveOrganisationDialog);

  const handleClickArchive = useCallback(
    (organisation: App.Crm.Organisations.Data.Responses.OrganisationRowData) => {
      setSelectedOrganisation(organisation);
      openArchiveDialog();
    },
    [setSelectedOrganisation, openArchiveDialog]
  );

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Organisations.Data.Responses.OrganisationRowData, any>[]>(
    () => [
      columnHelper.accessor('name', {
        header: 'Name',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('primaryContact', {
        header: 'Primary Contacts',
        size: 200,
      }),
      columnHelper.accessor('type', {
        id: 'type',
        header: 'Type',
        size: 150,
      }),
      columnHelper.accessor('roles', {
        id: 'Role',
        header: 'Role',
        size: 200,
        cell: ({ row }) => <Typography>{row.original.roles.join(',')}</Typography>,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Created',
        size: 150,
        cell: ({ row }) => (
          <Typography variant="small" noWrap>
            {row.original.createdAt ? format(row.original.createdAt, DateFormat.DAY_MONTH_YEAR_TIME) : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated',
        size: 200,
        cell: ({ row }) => (
          <Stack direction={'row'} spacing={2} alignItems={'center'} justifyContent={'space-between'}>
            <Typography variant="small" noWrap>
              {row.original.updatedAt ? format(row.original.updatedAt, DateFormat.DAY_MONTH_YEAR_TIME) : '-'}
            </Typography>
            {row.original.isArchived ? (
              <Tooltip title={'Archived'} placement={'top'}>
                <Inventory2Outlined color={'warning'} fontSize={'small'} />
              </Tooltip>
            ) : (
              <Box />
            )}
          </Stack>
        ),
      }),
      createActionsDisplayColumn({
        getMenuItems: (org) => [
          {
            title: 'View',
            onClick: () => navigate(paths.organisations.organisation.href(org.id)),
          },
          {
            title: 'Archive',
            onClick: () => handleClickArchive(org),
          },
        ],
      }),
    ],
    [columnHelper, handleClickArchive, navigate]
  );

  if (organisations.length > 0) {
    columns.unshift(createSelectionColumn());
  }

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
            placeholder={'Search this list'}
            value={searchValue}
            onChange={(e) => {
              setSearchValue(e.target.value);
              onSearch?.(e.target.value);
            }}
            onKeyDown={(e) => e.key === 'Enter' && onSearch?.(searchValue)}
            slotProps={{ input: { startAdornment: <SearchOutlined sx={{ color: 'text.secondary' }} /> } }}
          />
        </Stack>
      )}

      <NodifiTable
        data={organisations ?? []}
        columns={columns}
        isLoading={isFetching}
        rowConfig={{
          onClickRow: (row: App.Crm.Organisations.Data.Responses.OrganisationRowData) =>
            navigate(paths.organisations.organisation.href(row.id)),
        }}
      />

      <TableActions
        primaryAction={{
          text: 'Edit',
          onClick: () => true,
          buttonProps: { variant: 'light', color: 'primary', disabled: true },
        }}
        secondaryAction={{
          text: 'Archive',
          onClick: () => true,
          buttonProps: { variant: 'light', color: 'warning', startIcon: <Inventory2Outlined />, disabled: true },
        }}
        tertiaryAction={{
          text: 'Bulk Edit',
          buttonProps: { variant: 'text', color: 'inherit', disabled: true },
          onClick: () => false,
        }}
        itemsSelected={50}
        selectAllAction={{
          text: 'Select all 123,456 items',
          buttonProps: { variant: 'text', color: 'primary', disabled: true },
          onClick: () => false,
        }}
      />

      <ArchiveOrganisationDialog organisation={selectedOrganisation} />
    </>
  );
};
