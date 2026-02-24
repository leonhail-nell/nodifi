import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  type ColumnDef,
  type OnChangeFn,
  type RowSelectionState,
  type SortingState,
  createColumnHelper,
} from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router-dom';
import { DateFormat, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { NodifiTableSearch } from '../common/NodifiTable/NodifiTableSearch.component';
import { TableActions } from '../common/TableActions.component';
import { ArchiveGroupDialog } from './ArchiveGroupDialog.component';

interface GroupsContentProps {
  data: App.Crm.Collections.Data.Responses.CollectionRowData[];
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
}

export const GroupsContent = ({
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
}: GroupsContentProps) => {
  const navigate = useNavigate();
  const [rowSelection, setRowSelection] = useState<RowSelectionState>({});
  const [selectedGroups, setSelectedGroups] = useState<App.Crm.Collections.Data.Responses.CollectionRowData[]>([]);
  const [selectedGroup, setSelectedGroup] = useState<App.Crm.Collections.Data.Responses.CollectionRowData>();
  const columnHelper = createColumnHelper<App.Crm.Collections.Data.Responses.CollectionRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveGroupDialog);
  const { ref: inViewRef, inView } = useInView();

  const handleSearch = useCallback(
    (term?: string) => {
      if (term !== undefined) {
        onSearchChange(term);
      }
    },
    [onSearchChange]
  );

  const isAllItemsSelected = useMemo(() => selectedGroups.length === total && total > 0, [selectedGroups, total]);

  const handleClickGroup = useCallback(
    (group: App.Crm.Collections.Data.Responses.CollectionRowData) => navigate(`/groups/${group.id}`),
    [navigate]
  );

  const handleClickArchive = useCallback(
    (group: App.Crm.Collections.Data.Responses.CollectionRowData) => {
      setSelectedGroup(group);
      openArchiveDialog();
    },
    [setSelectedGroup, openArchiveDialog]
  );

  useEffect(() => {
    if (inView && hasNextPage && !isFetchingNextPage) {
      fetchNextPage();
    }
  }, [inView, hasNextPage, isFetchingNextPage, fetchNextPage]);

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Collections.Data.Responses.CollectionRowData, any>[]>(
    () => [
      createSelectionColumn(),
      columnHelper.accessor('name', {
        header: 'Name',
        minSize: 250,
        enableSorting: true,
      }),
      columnHelper.accessor('primaryContact', {
        header: 'Primary Contact',
        size: 200,
      }),
      columnHelper.accessor('deals', {
        header: 'Loans',
        size: 250,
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
        getMenuItems: (row: App.Crm.Collections.Data.Responses.CollectionRowData) => [
          {
            title: 'View',
            onClick: () => handleClickGroup(row),
          },
          {
            title: t('archiveText', { ns: 'newCrm', context: String(row?.isArchived) }),
            onClick: () => handleClickArchive(row),
          },
        ],
      }),
    ],
    [columnHelper, handleClickGroup, handleClickArchive]
  );

  return (
    <>
      {searchable && <NodifiTableSearch searchTerm={searchTerm} onChange={onSearchChange} onSearch={handleSearch} />}

      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'groups-list-table',
          },
        }}
        data={data}
        columns={columns}
        isLoading={isPending}
        isFetchingNextPage={isFetchingNextPage}
        rowSelectionState={rowSelection}
        onRowSelectionStateChange={setRowSelection}
        onChangeSelectedRows={setSelectedGroups}
        onScrollEnd={inViewRef}
        rowConfig={{
          onClickRow: (row: App.Crm.Collections.Data.Responses.CollectionRowData) => handleClickGroup(row),
        }}
        {...(onSortingChange && {
          sortingConfig: {
            sorting,
            onSortingChange,
          },
        })}
      />

      {selectedGroups.length > 0 && (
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
          itemsSelected={selectedGroups.length}
          selectAllAction={{
            text: `${isAllItemsSelected ? 'Unselect' : 'Select'} all ${total} items`,
            buttonProps: { variant: 'text', color: 'primary', disabled: total === 0 },
            onClick: () => {
              if (isAllItemsSelected) {
                setRowSelection({});
              } else {
                const allSelected: RowSelectionState = {};
                data.forEach((_, index) => {
                  allSelected[index] = true;
                });
                setRowSelection(allSelected);
              }
            },
          }}
        />
      )}

      <ArchiveGroupDialog group={selectedGroup} />
    </>
  );
};
