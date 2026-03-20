import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Box, Chip, Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import { CrmEnumsIntroducerAgreementType, CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import {
  createColumnHelper,
  type ColumnDef,
  type OnChangeFn,
  type RowSelectionState,
  type SortingState,
  type VisibilityState,
} from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router-dom';
import { AssetFinanceExchangeLogo, DateFormat, Modal } from '../../constants';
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
  columnVisibility?: VisibilityState;
}

export const OrganisationsContent = ({
  data,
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
  columnVisibility,
}: OrganisationsContentProps) => {
  const navigate = useNavigate();
  const notifications = useNotifications();
  const [rowSelection, setRowSelection] = useState<RowSelectionState>({});
  const [selectedOrganisations, setSelectedOrganisations] = useState<
    App.Crm.Organisations.Data.Responses.OrganisationRowData[]
  >([]);
  const [selectedOrganisation, setSelectedOrganisation] =
    useState<App.Crm.Organisations.Data.Responses.OrganisationRowData>();
  const columnHelper = createColumnHelper<App.Crm.Organisations.Data.Responses.OrganisationRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveOrganisationDialog);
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
          setRowSelection({});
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

  const handleBulkEditSuccess = useCallback(() => {
    setSelectedOrganisations([]);
    setRowSelection({});
  }, []);

  const formatPrimaryContacts = (contacts: string[]) => contacts.join(', ');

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
          isGrow: true,
        },
      }),
      columnHelper.accessor('primaryContacts', {
        header: 'Primary Contact',
        size: 200,
        meta: {
          isGrow: true,
        },
        cell: ({ row }) => <Typography noWrap>{formatPrimaryContacts(row.original.primaryContacts)}</Typography>,
      }),
      columnHelper.accessor('introducerAgreementType', {
        header: 'Introducer',
        size: 180,
        cell: ({ row }) => {
          const type = row.original.introducerAgreementType;

          if (!type || type === CrmEnumsIntroducerAgreementType.None) {
            return null;
          }

          if (type === CrmEnumsIntroducerAgreementType.AFX) {
            return <Box component="img" src={AssetFinanceExchangeLogo} alt="AFX" sx={{ height: 24 }} />;
          }

          return <Chip label={type} size="small" variant="light" color="info" />;
        },
      }),
      columnHelper.accessor('introducerCategory', {
        header: 'Introducer Category',
        size: 200,
        cell: ({ row }) => <Typography noWrap>{row.original.introducerCategory}</Typography>,
      }),
      columnHelper.accessor('hasPortalAccess', {
        header: 'Portal Access',
        size: 140,
        cell: ({ row }) => <Typography noWrap>{row.original.hasPortalAccess ? 'Yes' : 'No'}</Typography>,
      }),
      columnHelper.accessor('state', {
        header: 'State',
        size: 120,
        cell: ({ row }) => <Typography noWrap>{row.original.state}</Typography>,
      }),
      columnHelper.accessor('ownerName', {
        header: 'Owner',
        size: 180,
        meta: {
          isGrow: true,
        },
        cell: ({ row }) => <Typography noWrap>{row.original.ownerName}</Typography>,
      }),
      columnHelper.accessor('type', {
        id: 'type',
        header: 'Type',
        size: 150,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Created',
        size: 150,
        enableSorting: true,
        cell: ({ row }) => (
          <Typography variant="small" noWrap>
            {row.original.createdAt ? format(row.original.createdAt, DateFormat.DAY_MONTH_YEAR_TIME) : ''}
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
              {row.original.updatedAt ? format(row.original.updatedAt, DateFormat.DAY_MONTH_YEAR_TIME) : ''}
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
      {searchable && (
        <NodifiTableSearch
          searchTerm={searchTerm}
          onChange={onSearchChange}
          onSearch={handleSearch}
          view={view}
          onViewChange={onViewChange}
          viewOptions={[
            { value: CrmEnumsListViewOption.RecentlyViewed },
            { value: CrmEnumsListViewOption.All, label: 'All Organisations' },
            { value: CrmEnumsListViewOption.AllIntroducers },
          ]}
        />
      )}

      <NodifiTable
        data={data}
        columns={columns}
        isLoading={isPending}
        isFetchingNextPage={isFetchingNextPage}
        getRowId={(row) => row.id}
        rowSelectionState={rowSelection}
        onRowSelectionStateChange={setRowSelection}
        onChangeSelectedRows={setSelectedOrganisations}
        onScrollEnd={inViewRef}
        scrollResetKey={view}
        columnVisibility={columnVisibility}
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
          secondaryAction={{
            text: 'Archive',
            onClick: handleBulkArchive,
            buttonProps: {
              variant: 'light',
              color: 'warning',
              startIcon: <Inventory2Outlined />,
              disabled: selectedOrganisations.length === 0,
              loading: bulkArchiveMutation.isPending,
            },
          }}
          itemsSelected={selectedOrganisations.length}
        />
      )}

      <ArchiveOrganisationDialog organisation={selectedOrganisation} />
      <BulkEditOrganisationsDialog organisations={selectedOrganisations} onSuccess={handleBulkEditSuccess} />
    </>
  );
};
