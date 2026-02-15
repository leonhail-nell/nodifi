import EditOutlinedIcon from '@mui/icons-material/EditOutlined';
import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Box, Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import { TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { formatAcn } from '@nodifi/utils';
import { createColumnHelper, type ColumnDef, type OnChangeFn, type SortingState } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router-dom';
import { DateFormat, Modal } from '../../constants';
import { useBulkArchiveOrganisations, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { NodifiTableSearch } from '../common/NodifiTable/NodifiTableSearch.component';
import { TableActions } from '../common/TableActions.component';
import { ArchiveOrganisationDialog } from './ArchiveOrganisationDialog.component';
import { BulkEditOrganisationsDialog } from './BulkEditOrganisationsDialog.component';

interface OrganisationsContentProps {
  data: App.Crm.Organisations.Data.Responses.OrganisationRowData[];
  total: number;
  isPending: boolean;
  isFetching: boolean;
  isFetchingNextPage: boolean;
  hasNextPage: boolean;
  fetchNextPage: () => void;
  searchable?: boolean;
  searchTerm: string;
  onSearchChange: (term: string) => void;
  sorting?: SortingState;
  onSortingChange?: OnChangeFn<SortingState>;
  view?: TypeOfCrmEnumsListViewOption;
  onViewChange?: (view: TypeOfCrmEnumsListViewOption) => void;
}

export const OrganisationsContent = ({
  data,
  total,
  isPending,
  isFetchingNextPage,
  hasNextPage,
  fetchNextPage,
  searchable = false,
  searchTerm,
  onSearchChange,
  sorting = [],
  onSortingChange,
  view,
  onViewChange,
}: OrganisationsContentProps) => {
  const navigate = useNavigate();
  const notifications = useNotifications();
  const [selectAll, setSelectAll] = useState(false);
  const [selectedOrganisations, setSelectedOrganisations] = useState<
    App.Crm.Organisations.Data.Responses.OrganisationRowData[]
  >([]);
  const [selectedOrganisation, setSelectedOrganisation] =
    useState<App.Crm.Organisations.Data.Responses.OrganisationRowData>();
  const columnHelper = createColumnHelper<App.Crm.Organisations.Data.Responses.OrganisationRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveOrganisationDialog);
  const [openBulkEditDialog] = useModal(Modal.BulkEditOrganisationsDialog);
  const { ref: inViewRef, inView } = useInView();

  const bulkArchiveMutation = useBulkArchiveOrganisations();

  const handleSearch = useCallback(
    (term?: string) => {
      if (term !== undefined) {
        onSearchChange(term);
      }
    },
    [onSearchChange]
  );

  const isAllItemsSelected = useMemo(
    () => selectedOrganisations.length === total && total > 0,
    [selectedOrganisations, total]
  );

  const handleClickArchive = useCallback(
    (organisation: App.Crm.Organisations.Data.Responses.OrganisationRowData) => {
      setSelectedOrganisation(organisation);
      openArchiveDialog();
    },
    [setSelectedOrganisation, openArchiveDialog]
  );

  const handleBulkArchive = useCallback(() => {
    const organisationIds = selectedOrganisations.map((org) => org.id);
    bulkArchiveMutation.mutate(
      { organisations: organisationIds },
      {
        onSuccess: (data: { affected: number }) => {
          notifications.addNotification({
            title: `${data.affected} organisation${data.affected === 1 ? '' : 's'} archived successfully`,
            severity: 'success',
          });
          setSelectedOrganisations([]);
          setSelectAll(false);
        },
        onError: () => {
          notifications.addNotification({
            title: 'Failed to archive organisations',
            severity: 'error',
          });
        },
      }
    );
  }, [selectedOrganisations, bulkArchiveMutation, notifications]);

  const handleBulkEdit = useCallback(() => {
    openBulkEditDialog();
  }, [openBulkEditDialog]);

  const handleBulkEditSuccess = useCallback(() => {
    setSelectedOrganisations([]);
    setSelectAll(false);
  }, []);

  useEffect(() => {
    if (inView && hasNextPage && !isFetchingNextPage) {
      fetchNextPage();
    }
  }, [inView, hasNextPage, isFetchingNextPage, fetchNextPage]);

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Organisations.Data.Responses.OrganisationRowData, any>[]>(
    () => [
      createSelectionColumn(),
      columnHelper.accessor('name', {
        header: 'Name',
        size: 200,
        enableSorting: true,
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
      columnHelper.accessor('acn', {
        header: 'ACN',
        size: 130,
        cell: ({ row }) => (
          <Typography variant="small" noWrap>
            {row.original.acn ? formatAcn(row.original.acn) : '-'}
          </Typography>
        ),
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
        enableSorting: true,
        cell: ({ row }) => (
          <Typography variant="small" noWrap>
            {row.original.createdAt ? format(row.original.createdAt, DateFormat.DAY_MONTH_YEAR_TIME) : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated',
        size: 200,
        enableSorting: true,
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

  const hasSelection = selectedOrganisations.length > 0;

  return (
    <>
      {searchable && (
        <NodifiTableSearch
          searchTerm={searchTerm}
          onChange={onSearchChange}
          onSearch={handleSearch}
          view={view}
          onViewChange={onViewChange}
        />
      )}

      <NodifiTable
        data={data}
        columns={columns}
        isLoading={isPending}
        isFetchingNextPage={isFetchingNextPage}
        isSelectAll={selectAll}
        onChangeSelectedRows={setSelectedOrganisations}
        onScrollEnd={inViewRef}
        scrollResetKey={view}
        rowConfig={{
          onClickRow: (row: App.Crm.Organisations.Data.Responses.OrganisationRowData) =>
            navigate(paths.organisations.organisation.href(row.id)),
        }}
        {...(onSortingChange && {
          sortingConfig: {
            sorting,
            onSortingChange,
          },
        })}
      />

      {selectedOrganisations.length > 0 && (
        <TableActions
          primaryAction={{
            text: 'Edit',
            onClick: handleBulkEdit,
            buttonProps: {
              variant: 'light',
              color: 'primary',
              disabled: !hasSelection,
              startIcon: <EditOutlinedIcon />,
            },
          }}
          secondaryAction={{
            text: 'Archive',
            onClick: handleBulkArchive,
            buttonProps: {
              variant: 'light',
              color: 'warning',
              startIcon: <Inventory2Outlined />,
              disabled: !hasSelection,
              loading: bulkArchiveMutation.isPending,
            },
          }}
          itemsSelected={selectedOrganisations.length}
          selectAllAction={{
            text: `${isAllItemsSelected ? 'Unselect' : 'Select'} all ${total} items`,
            buttonProps: { variant: 'text', color: 'primary', disabled: total === 0 },
            onClick: () => setSelectAll(!selectAll),
          }}
        />
      )}

      <ArchiveOrganisationDialog organisation={selectedOrganisation} />
      <BulkEditOrganisationsDialog organisations={selectedOrganisations} onSuccess={handleBulkEditSuccess} />
    </>
  );
};
