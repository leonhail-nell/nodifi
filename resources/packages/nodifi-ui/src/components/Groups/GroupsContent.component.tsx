import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { DateFormat, Modal } from '../../constants';
import { useGetGroups, useModal } from '../../hooks';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { NodifiTableSearch } from '../common/NodifiTable/NodifiTableSearch.component';
import { TableActions } from '../common/TableActions.component';
import { ArchiveGroupDialog } from './ArchiveGroupDialog.component';

export const GroupsContent = ({ searchable = false }: { searchable: boolean }) => {
  const navigate = useNavigate();
  const [searchTerm, setSearchTerm] = useState('');
  const [selectAll, setSelectAll] = useState(false);
  const [selectedGroups, setSelectedGroups] = useState<App.Crm.Collections.Data.Responses.CollectionRowData[]>([]);
  const [selectedGroup, setSelectedGroup] = useState<App.Crm.Collections.Data.Responses.CollectionRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveGroupDialog);
  const { data: groups, isFetching } = useGetGroups({
    filter: searchTerm,
  });

  const handleSearch = useCallback(
    (searchTerm?: string) => {
      if (searchTerm) {
        setSearchTerm(searchTerm);
      }
    },
    [setSearchTerm]
  );

  const isAllItemsSelected = useMemo(
    () => selectedGroups.length === groups?.data.length && groups?.data.length > 0,
    [selectedGroups, groups]
  );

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

  const columnHelper = createColumnHelper<App.Crm.Collections.Data.Responses.CollectionRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Collections.Data.Responses.CollectionRowData, any>[]>(
    () => [
      createSelectionColumn(),
      columnHelper.accessor('name', {
        header: 'Name',
        minSize: 250,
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
      {searchable && <NodifiTableSearch searchTerm={searchTerm} onChange={setSearchTerm} onSearch={handleSearch} />}

      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'groups-list-table',
          },
        }}
        data={groups?.data ?? []}
        columns={columns}
        onChangeSelectedRows={setSelectedGroups}
        isSelectAll={selectAll}
        isLoading={isFetching}
        rowConfig={{
          onClickRow: (row: App.Crm.Collections.Data.Responses.CollectionRowData) => handleClickGroup(row),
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
        itemsSelected={selectedGroups.length}
        selectAllAction={{
          text: `${isAllItemsSelected ? 'Unselect' : 'Select'} all ${groups?.data.length} items`,
          buttonProps: { variant: 'text', color: 'primary', disabled: groups?.data.length === 0 },
          onClick: () => setSelectAll(!selectAll),
        }}
      />
      <ArchiveGroupDialog group={selectedGroup} />
    </>
  );
};
