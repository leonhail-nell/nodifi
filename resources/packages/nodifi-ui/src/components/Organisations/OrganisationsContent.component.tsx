import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Box, Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { DateFormat, Modal } from '../../constants';
import { useGetCrmOrganisations, useModal } from '../../hooks';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { NodifiTableSearch } from '../common/NodifiTable/NodifiTableSearch.component';
import { TableActions } from '../NewCRM/TableActions.component';
import { ArchiveOrganisationDialog } from './ArchiveOrganisationDialog.component';

export const OrganisationsContent = ({ searchable = false }: { searchable: boolean }) => {
  const navigate = useNavigate();
  const [searchTerm, setSearchTerm] = useState('');
  const [selectAll, setSelectAll] = useState(false);
  const [selectedOrganisations, setSelectedOrganisations] = useState<
    App.Crm.Organisations.Data.Responses.OrganisationRowData[]
  >([]);
  const [selectedOrganisation, setSelectedOrganisation] =
    useState<App.Crm.Organisations.Data.Responses.OrganisationRowData>();
  const columnHelper = createColumnHelper<App.Crm.Organisations.Data.Responses.OrganisationRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveOrganisationDialog);
  const { data, isFetching } = useGetCrmOrganisations({ filter: searchTerm });

  const handleSearch = useCallback(
    (searchTerm?: string) => {
      if (searchTerm) {
        setSearchTerm(searchTerm);
      }
    },
    [setSearchTerm]
  );

  const isAllItemsSelected = useMemo(
    () => selectedOrganisations.length === data?.data.length && data?.data.length > 0,
    [selectedOrganisations, data]
  );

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
      createSelectionColumn(),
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
            title: t('archiveText', { ns: 'newCrm', context: String(org?.isArchived) }),
            onClick: () => handleClickArchive(org),
          },
        ],
      }),
    ],
    [columnHelper, handleClickArchive, navigate]
  );

  return (
    <>
      {searchable && <NodifiTableSearch searchTerm={searchTerm} onChange={setSearchTerm} onSearch={handleSearch} />}

      <NodifiTable
        data={data?.data ?? []}
        columns={columns}
        isLoading={isFetching}
        isSelectAll={selectAll}
        onChangeSelectedRows={setSelectedOrganisations}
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
        itemsSelected={selectedOrganisations.length}
        selectAllAction={{
          text: `${isAllItemsSelected ? 'Unselect' : 'Select'} all ${data?.data.length} items`,
          buttonProps: { variant: 'text', color: 'primary', disabled: data?.data.length === 0 },
          onClick: () => setSelectAll(!selectAll),
        }}
      />

      <ArchiveOrganisationDialog organisation={selectedOrganisation} />
    </>
  );
};
