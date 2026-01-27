import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { getDealSummaryPathFromApplicationStatus } from '@nodifi/utils/src/getDealSummaryPathFromApplicationStatus';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router';
import { DateFormat } from '../../constants';
import { LenderLogo } from '../common/LenderLogo.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

export const GroupApplicationsTable = ({
  applications,
}: {
  applications: App.Crm.Collections.Data.Responses.ApplicationRowData[];
}) => {
  const navigate = useNavigate();
  const columnHelper = createColumnHelper<App.Crm.Collections.Data.Responses.ApplicationRowData>();

  const handleClickApplicationRow = useCallback(
    (row: App.Crm.Collections.Data.Responses.ApplicationRowData) => {
      return navigate(
        getDealSummaryPathFromApplicationStatus(row.status ?? NodifiEnumValuesApplicationStatus.New, row.id)
      );
    },
    [navigate]
  );

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Collections.Data.Responses.ApplicationRowData, any>[]>(
    () => [
      columnHelper.accessor('description', {
        header: 'Description',
        minSize: 260,
      }),
      columnHelper.accessor('assignedTo', {
        header: 'Assigned To',
        minSize: 150,
      }),
      columnHelper.accessor('productType', {
        header: 'Product',
        size: 200,
        cell: (context) => <Typography noWrap>{t(context.getValue(), { ns: 'applicationProductTypes' })}</Typography>,
      }),
      columnHelper.accessor('status', {
        header: 'Status',
        size: 150,
      }),
      columnHelper.accessor('lender', {
        header: 'Lender',
        size: 150,
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'}>
            <LenderLogo
              slug={context.getValue().toLowerCase()}
              name={context.getValue()}
              maxWidth={100}
              maxHeight={20}
            />
          </Stack>
        ),
      }),
      columnHelper.accessor('lastUpdated', {
        header: 'Last Updated',
        size: 150,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.lastUpdated
              ? format(context.row.original.lastUpdated, DateFormat.DAY_MONTH_YEAR_TIME)
              : '-'}
          </Typography>
        ),
      }),
      createActionsDisplayColumn({
        getMenuItems: (row: App.Crm.Collections.Data.Responses.ApplicationRowData) => [
          {
            title: 'Edit',
            onClick: () => handleClickApplicationRow(row),
          },
        ],
      }),
    ],
    [columnHelper, handleClickApplicationRow]
  );

  return (
    <Stack spacing={1}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Applications</Typography>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'group-applications-table',
          },
        }}
        data={applications}
        columns={columns}
        rowConfig={{
          onClickRow: handleClickApplicationRow,
        }}
      />
    </Stack>
  );
};
