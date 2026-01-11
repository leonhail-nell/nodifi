import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, TextField, Tooltip, Typography } from '@mui/material';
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
import { ArchiveGroupDialog } from './ArchiveGroupDialog.component';

export const GroupsList = ({
  groups,
  isFetching,
}: {
  groups: App.Crm.Collections.Data.Responses.CollectionRowData[];
  isFetching: boolean;
}) => {
  const navigate = useNavigate();
  const [selectedGroup, setSelectedGroup] = useState<App.Crm.Collections.Data.Responses.CollectionRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveGroupDialog);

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
            title: 'Archive',
            onClick: () => handleClickArchive(row),
          },
        ],
      }),
    ],
    [columnHelper, handleClickGroup, handleClickArchive]
  );

  return (
    <>
      <Stack direction={'row'} spacing={2} mb={2} px={2}>
        <Box width={300}>
          <Autocomplete
            value={'All Groups'}
            isOptionEqualToValue={(option, value) => value === option}
            options={['All Groups', 'All Introducers', 'Upcoming Birthdays']}
            renderInput={(params) => <TextField {...params} placeholder="Select" />}
          />
        </Box>
        <TextField
          fullWidth
          placeholder="Search this list"
          onChange={() => true}
          onKeyDown={(e) => e.key === 'Enter' && true}
          slotProps={{ input: { startAdornment: <SearchOutlined sx={{ color: 'text.secondary' }} /> } }}
        />
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'groups-list-table',
          },
        }}
        data={groups}
        columns={columns}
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
        tertiaryAction={{
          text: 'Bulk Edit',
          buttonProps: { variant: 'text', color: 'inherit', disabled: true },
          onClick: () => false,
        }}
        itemsSelected={1}
        {...(groups &&
          groups?.length > 0 && {
            selectAllAction: {
              text: `Select all ${groups.length} items`,
              buttonProps: { variant: 'text', color: 'primary', disabled: true },
              onClick: () => false,
            },
          })}
      />
      <ArchiveGroupDialog group={selectedGroup} />
    </>
  );
};
