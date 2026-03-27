import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import EditOutlinedIcon from '@mui/icons-material/EditOutlined';
import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Box, Chip, Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { formatPhoneWithPattern } from '@nodifi/utils';
import {
  type ColumnDef,
  type OnChangeFn,
  type RowSelectionState,
  type SortingState,
  type VisibilityState,
  createColumnHelper,
} from '@tanstack/react-table';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router-dom';
import { AssetFinanceExchangeLogoSmall, Modal } from '../../constants';
import { useBulkArchiveIndividuals, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { ContactLink } from '../common/ContactLink.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { NodifiTableSearch } from '../common/NodifiTable/NodifiTableSearch.component';
import { TableActions } from '../common/TableActions.component';
import { ArchiveIndividualDialog } from './ArchiveIndividualDialog.component';
import { BulkEditIndividualsDialog } from './BulkEditIndividualsDialog.component';

interface IndividualsListProps {
  individuals: App.Crm.Individuals.Data.Responses.IndividualRowData[];
  total?: number;
  isPending: boolean;
  isFetchingNextPage?: boolean;
  hasNextPage?: boolean;
  fetchNextPage?: () => void;
  searchTerm?: string;
  onSearchChange?: (term: string) => void;
  view?: TypeOfCrmEnumsListViewOption;
  onViewChange?: (view: TypeOfCrmEnumsListViewOption) => void;
  showSearchBar?: boolean;
  showCheckboxes?: boolean;
  showTableActions?: boolean;
  sorting?: SortingState;
  onSortingChange?: OnChangeFn<SortingState>;
  onBulkEditSuccess?: () => void;
  columnVisibility?: VisibilityState;
}

export const IndividualsList = ({
  individuals = [],
  isPending,
  isFetchingNextPage = false,
  hasNextPage = false,
  fetchNextPage,
  searchTerm = '',
  view,
  onViewChange,
  onSearchChange = () => {},
  showSearchBar = true,
  showCheckboxes = true,
  showTableActions = true,
  sorting = [],
  onSortingChange,
  onBulkEditSuccess,
  columnVisibility = {
    introducerPhone: false,
    introducerEmail: false,
    isArchived: false,
    ownerName: false,
    introducerOrganisationName: false,
    hasPortalAccess: false,
    chips: false,
  },
}: IndividualsListProps) => {
  const navigate = useNavigate();
  const notifications = useNotifications();
  const [rowSelection, setRowSelection] = useState<RowSelectionState>({});
  const [selectedIndividuals, setSelectedIndividuals] = useState<
    App.Crm.Individuals.Data.Responses.IndividualRowData[]
  >([]);
  const [selectedIndividual, setSelectedIndividual] = useState<App.Crm.Individuals.Data.Responses.IndividualRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveIndividualDialog);
  const [openBulkEditDialog] = useModal(Modal.BulkEditIndividualsDialog);
  const { ref: inViewRef, inView } = useInView();

  const bulkArchiveMutation = useBulkArchiveIndividuals();

  const selectionColumn = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.IndividualRowData, unknown>[]>(
    () => (showCheckboxes ? [createSelectionColumn()] : []),
    [showCheckboxes]
  );

  const handleClickIndividual = useCallback(
    (individual: App.Crm.Individuals.Data.Responses.IndividualRowData) => navigate(`/individuals/${individual.id}`),
    [navigate]
  );

  const handleClickArchive = useCallback(
    (individual: App.Crm.Individuals.Data.Responses.IndividualRowData) => {
      setSelectedIndividual(individual);
      openArchiveDialog();
    },
    [setSelectedIndividual, openArchiveDialog]
  );

  const handleBulkArchive = useCallback(() => {
    const individualIds = selectedIndividuals.map((ind) => ind.id);
    bulkArchiveMutation.mutate(
      { individuals: individualIds },
      {
        onSuccess: (data: { affected: number }) => {
          notifications.addNotification({
            title: `${data.affected} individual${data.affected === 1 ? '' : 's'} archived successfully`,
            severity: 'success',
          });
          setSelectedIndividuals([]);
          setRowSelection({});
        },
        onError: () => {
          notifications.addNotification({
            title: 'Failed to archive individuals',
            severity: 'error',
          });
        },
      }
    );
  }, [selectedIndividuals, bulkArchiveMutation, notifications]);

  const handleBulkEdit = useCallback(() => {
    openBulkEditDialog();
  }, [openBulkEditDialog]);

  const handleBulkEditSuccess = useCallback(() => {
    setSelectedIndividuals([]);
    setRowSelection({});
    onBulkEditSuccess?.();
  }, [onBulkEditSuccess]);

  const columnHelper = createColumnHelper<App.Crm.Individuals.Data.Responses.IndividualRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.IndividualRowData, any>[]>(
    () => [
      ...selectionColumn,
      columnHelper.accessor('name', {
        header: 'Name',
        minSize: 200,
        enableSorting: true,
        meta: {
          isGrow: true,
        },
        cell: (context) => (
          <Typography variant="body2" noWrap>
            {context.getValue()}
          </Typography>
        ),
      }),
      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 250,
        enableSorting: true,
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
        size: 250,
        enableSorting: true,
        cell: (context) =>
          !context.getValue() ? (
            <Typography noWrap>—</Typography>
          ) : (
            <ContactLink
              noWrap
              href={`mailto:${context.getValue()}`}
              onClick={(e) => e.stopPropagation()}
              value={context.getValue()}
            />
          ),
      }),
      columnHelper.accessor('introducerPhone', {
        header: 'Phone',
        size: 200,
        enableSorting: false,
      }),
      columnHelper.accessor('introducerEmail', {
        header: 'Email',
        size: 250,
        enableSorting: false,
      }),
      columnHelper.accessor('introducerOrganisationName', {
        header: 'Organisation',
        size: 250,
        enableSorting: false,
        cell: (context) => {
          return (
            <Stack direction={'row'} spacing={1}>
              {context.row.original.isAfxIntroducer && (
                <Stack justifyContent={'center'}>
                  <Box component="img" src={AssetFinanceExchangeLogoSmall} alt="AFX" sx={{ height: 14 }} />
                </Stack>
              )}
              <Typography noWrap>{context.row.original.introducerOrganisationName}</Typography>
            </Stack>
          );
        },
      }),
      columnHelper.display({
        id: 'chips',
        minSize: 225,
        enableSorting: false,
        cell: (context) => {
          return (
            <Stack direction={'row'} spacing={1}>
              {context.row.original.isSoleTrader && (
                <Chip label={'Sole Trader'} size="small" variant="light" color="info" />
              )}
              {context.row.original.isIntroducer && (
                <Chip label={'Introducer'} size="small" variant="light" color="info" />
              )}
            </Stack>
          );
        },
      }),
      columnHelper.accessor('ownerName', {
        header: 'Owner',
        size: 250,
        enableSorting: false,
      }),
      columnHelper.display({
        id: 'hasPortalAccess',
        size: 40,
        meta: {
          align: 'center',
          noPadding: true,
        },
        cell: (context) =>
          context.row.original.hasPortalAccess && (
            <Tooltip title={'Portal access enabled'} placement={'top'}>
              <Chip
                icon={<AccountCircleOutlined />}
                size="small"
                variant="light"
                color="success"
                sx={{
                  '& .MuiChip-label': { display: 'none' },
                  '& .MuiChip-icon': { mx: 0 },
                  width: 26,
                  height: 26,
                }}
              />
            </Tooltip>
          ),
      }),
      columnHelper.accessor('isArchived', {
        header: '',
        size: 10,
        cell: (context) =>
          context.row.original.isArchived && (
            <Stack>
              <Tooltip title={'Archived'} placement={'top'}>
                <Inventory2Outlined color={'warning'} fontSize={'small'} />
              </Tooltip>
            </Stack>
          ),
      }),
      createActionsDisplayColumn({
        getMenuItems: (row: App.Crm.Individuals.Data.Responses.IndividualRowData) => [
          {
            title: 'View',
            onClick: () => handleClickIndividual(row),
          },
          {
            title: t('archiveText', { ns: 'newCrm', context: String(row.isArchived) }),
            onClick: () => handleClickArchive(row),
          },
        ],
      }),
    ],
    [selectionColumn, columnHelper, handleClickIndividual, handleClickArchive]
  );

  const handleSearch = useCallback(
    (term?: string) => {
      if (term !== undefined) {
        onSearchChange(term);
      }
    },
    [onSearchChange]
  );

  useEffect(() => {
    if (inView && hasNextPage && !isFetchingNextPage && fetchNextPage) {
      fetchNextPage();
    }
  }, [inView, hasNextPage, isFetchingNextPage, fetchNextPage]);

  const hasSelection = selectedIndividuals.length > 0;

  return (
    <>
      {showSearchBar && (
        <NodifiTableSearch
          searchTerm={searchTerm}
          onChange={onSearchChange}
          onSearch={handleSearch}
          view={view}
          onViewChange={onViewChange}
          viewOptions={[
            { value: CrmEnumsListViewOption.RecentlyViewed },
            { value: CrmEnumsListViewOption.All, label: 'All Individuals' },
            { value: CrmEnumsListViewOption.AllIntroducers },
          ]}
        />
      )}

      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'individuals-list-table',
          },
        }}
        data={individuals}
        columns={columns}
        columnVisibility={columnVisibility}
        getRowId={(row) => (row.introducerUserId ? `${row.id}-${row.introducerUserId}` : row.id)}
        rowSelectionState={rowSelection}
        onRowSelectionStateChange={setRowSelection}
        onChangeSelectedRows={setSelectedIndividuals}
        isLoading={isPending}
        isFetchingNextPage={isFetchingNextPage}
        onScrollEnd={fetchNextPage ? inViewRef : undefined}
        scrollResetKey={view}
        rowConfig={{
          onClickRow: (row: App.Crm.Individuals.Data.Responses.IndividualRowData) => handleClickIndividual(row),
        }}
        {...(onSortingChange && {
          sortingConfig: {
            sorting,
            onSortingChange,
          },
        })}
      />

      {showTableActions && selectedIndividuals.length > 0 && (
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
          itemsSelected={selectedIndividuals.length}
        />
      )}
      <ArchiveIndividualDialog individual={selectedIndividual} />
      <BulkEditIndividualsDialog individuals={selectedIndividuals} onSuccess={handleBulkEditSuccess} />
    </>
  );
};

export { type IndividualsListProps };
