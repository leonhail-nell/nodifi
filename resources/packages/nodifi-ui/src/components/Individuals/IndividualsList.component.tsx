import EditOutlinedIcon from '@mui/icons-material/EditOutlined';
import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { type ColumnDef, type OnChangeFn, type SortingState, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router-dom';
import { DateFormat, Modal } from '../../constants';
import { useBulkArchiveIndividuals, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { NodifiTableSearch } from '../common/NodifiTable/NodifiTableSearch.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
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
}

export const IndividualsList = ({
  individuals = [],
  total = 0,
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
}: IndividualsListProps) => {
  const navigate = useNavigate();
  const notifications = useNotifications();
  const [selectAll, setSelectAll] = useState(false);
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
          setSelectAll(false);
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
    setSelectAll(false);
    onBulkEditSuccess?.();
  }, [onBulkEditSuccess]);

  const columnHelper = createColumnHelper<App.Crm.Individuals.Data.Responses.IndividualRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.IndividualRowData, any>[]>(
    () => [
      ...selectionColumn,
      columnHelper.accessor('name', {
        header: 'Name',
        minSize: 250,
        enableSorting: true,
      }),
      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 200,
        enableSorting: true,
      }),
      columnHelper.accessor('email', {
        header: 'Email',
        size: 250,
        enableSorting: true,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Created',
        size: 180,
        enableSorting: true,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.createdAt
              ? format(context.row.original.createdAt, DateFormat.DAY_MONTH_YEAR_TIME)
              : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated',
        size: 180,
        enableSorting: true,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.updatedAt
              ? format(context.row.original.updatedAt, DateFormat.DAY_MONTH_YEAR_TIME)
              : '-'}
          </Typography>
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
    [columnHelper, handleClickIndividual, handleClickArchive, selectionColumn]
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
        onChangeSelectedRows={setSelectedIndividuals}
        isSelectAll={selectAll}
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
        <>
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
            selectAllAction={{
              text: `${total === selectedIndividuals.length ? 'Unselect' : 'Select'} all ${total} items`,
              buttonProps: { variant: 'text', color: 'primary', disabled: total === 0 },
              onClick: () => setSelectAll(!selectAll),
            }}
          />
          <ArchiveIndividualDialog individual={selectedIndividual} />
          <BulkEditIndividualsDialog individuals={selectedIndividuals} onSuccess={handleBulkEditSuccess} />
        </>
      )}
    </>
  );
};

export { type IndividualsListProps };
