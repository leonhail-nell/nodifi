import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Stack, Tooltip } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router';
import { PageRowDefault } from '../../constants';
import { useApplications } from '../../hooks/useApplications';
import { CoPilotIcon } from '../common/Icons/CoPilotIcon.component';
import { LenderLogo } from '../common/LenderLogo.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { NodifiTableSearch } from '../common/NodifiTable/NodifiTableSearch.component';
import { TableActions } from './TableActions.component';

export const DealsContent = ({ searchable = false }: { searchable: boolean }) => {
  const navigate = useNavigate();
  const [selectAll, setSelectAll] = useState(false);
  const [selectedApplications, setSelectedApplications] = useState<App.Data.Applications.ApplicationRowData[]>([]);
  const columnHelper = createColumnHelper<App.Data.Applications.ApplicationRowData>();
  const [searchTerm, setSearchTerm] = useState('');

  const { data, total, isFetching } = useApplications(1, PageRowDefault, {
    searchTerm,
  });

  const handleClickRow = useCallback(
    (application: App.Data.Applications.ApplicationRowData) => navigate(`/v2/applications/${application.guid}`),
    [navigate]
  );

  const handleChangeAssignee = useCallback((application: App.Data.Applications.ApplicationRowData) => {
    console.log('Change Assignee for application:', application);
  }, []);

  const handleDuplicate = useCallback((application: App.Data.Applications.ApplicationRowData) => {
    console.log('Duplicate application:', application);
  }, []);

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Data.Applications.ApplicationRowData, any>[]>(
    () => [
      columnHelper.accessor('name', {
        header: 'Application Name',
        size: 200,
        meta: {
          textOverflow: true,
        },
        cell: ({ row }) => (
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            {row.original.isCoPilot && (
              <Tooltip title={'Co-Pilot Deal'} placement={'top'}>
                <CoPilotIcon />
              </Tooltip>
            )}
            {row.original.name}
          </Stack>
        ),
      }),
      columnHelper.accessor('owner.name', {
        header: 'Assigned To',
        size: 150,
      }),
      columnHelper.accessor('product', {
        header: 'Product',
        size: 200,
      }),
      columnHelper.accessor('statusStage', {
        header: 'Status',
        size: 150,
      }),
      columnHelper.accessor('lender', {
        header: 'Lender',
        size: 150,
        cell: ({ row }) => (
          <Stack direction={'row'} alignItems={'center'}>
            {row.original.lender && (
              <LenderLogo
                slug={row.original.lender.slug}
                name={row.original.lender.name}
                maxWidth={100}
                maxHeight={20}
              />
            )}
          </Stack>
        ),
      }),
      columnHelper.accessor('requiredLoanAmount.currency', {
        header: 'Required Amount',
        size: 150,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Created',
        size: 150,
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated',
        size: 150,
      }),
      createActionsDisplayColumn({
        getMenuItems: (deal) => [
          {
            title: 'View',
            onClick: () => handleClickRow(deal),
          },
          {
            title: 'Change Assignee',
            onClick: () => handleChangeAssignee(deal),
          },
          {
            title: 'Duplicate',
            onClick: () => handleDuplicate(deal),
          },
        ],
      }),
    ],
    [columnHelper, handleChangeAssignee, handleClickRow, handleDuplicate]
  );

  if (data && data?.data.length > 0) {
    columns.unshift(createSelectionColumn());
  }

  const handleSearch = useCallback(
    (searchTerm?: string) => {
      if (searchTerm) {
        setSearchTerm(searchTerm);
      }
    },
    [setSearchTerm]
  );

  return (
    <>
      {searchable && <NodifiTableSearch searchTerm={searchTerm} onChange={setSearchTerm} onSearch={handleSearch} />}

      <NodifiTable
        data={data?.data || []}
        columns={columns}
        isLoading={isFetching}
        isSelectAll={selectAll}
        onChangeSelectedRows={setSelectedApplications}
        rowConfig={{
          onClickRow: (row: App.Data.Applications.ApplicationRowData) =>
            navigate(paths.applications.application.href(row.guid)),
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
        itemsSelected={selectedApplications.length}
        selectAllAction={{
          text: `${total === selectedApplications.length ? 'Unselect' : 'Select'} all ${total} items`,
          buttonProps: { variant: 'text', color: 'primary', disabled: total === 0 },
          onClick: () => setSelectAll(!selectAll),
        }}
      />
    </>
  );
};
