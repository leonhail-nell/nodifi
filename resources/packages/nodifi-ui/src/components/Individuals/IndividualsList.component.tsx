import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { type ColumnDef, type OnChangeFn, type SortingState, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router-dom';
import { DateFormat, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { NodifiTableSearch, ViewOption } from '../common/NodifiTable/NodifiTableSearch.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { TableActions } from '../common/TableActions.component';
import { ArchiveIndividualDialog } from './ArchiveIndividualDialog.component';

interface IndividualsListProps {
  individuals: App.Crm.Individuals.Data.Responses.IndividualRowData[];
  total?: number;
  isPending: boolean;
  isFetchingNextPage?: boolean;
  hasNextPage?: boolean;
  fetchNextPage?: () => void;
  searchTerm?: string;
  onSearchChange?: (term: string) => void;
  view?: ViewOption;
  onViewChange?: (view: ViewOption) => void;
  showSearchBar?: boolean;
  showCheckboxes?: boolean;
  showTableActions?: boolean;
  sorting?: SortingState;
  onSortingChange?: OnChangeFn<SortingState>;
}

export const IndividualsList = ({
  individuals = [],
  total = 0,
  isPending,
  isFetchingNextPage = false,
  hasNextPage = false,
  fetchNextPage,
  searchTerm = '',
  onSearchChange = () => {},
  showSearchBar = true,
  showCheckboxes = true,
  showTableActions = true,
  sorting = [],
  onSortingChange,
}: IndividualsListProps) => {
  const navigate = useNavigate();
  const [selectAll, setSelectAll] = useState(false);
  const [selectedIndividuals, setSelectedIndividuals] = useState<
    App.Crm.Individuals.Data.Responses.IndividualRowData[]
  >([]);
  const [selectedIndividual, setSelectedIndividual] = useState<App.Crm.Individuals.Data.Responses.IndividualRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveIndividualDialog);
  const { ref: inViewRef, inView } = useInView();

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
      columnHelper.accessor('roles', {
        header: 'Role',
        size: 200,
        cell: (context) => <Typography>{context.row.original.roles.join(',')}</Typography>,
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

  return (
    <>
      {showSearchBar && <NodifiTableSearch searchTerm={searchTerm} onChange={onSearchChange} onSearch={handleSearch} />}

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

      {showTableActions && (
        <>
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
            itemsSelected={selectedIndividuals.length}
            selectAllAction={{
              text: `${total === selectedIndividuals.length ? 'Unselect' : 'Select'} all ${total} items`,
              buttonProps: { variant: 'text', color: 'primary', disabled: total === 0 },
              onClick: () => setSelectAll(!selectAll),
            }}
          />
          <ArchiveIndividualDialog individual={selectedIndividual} />
        </>
      )}
    </>
  );
};
