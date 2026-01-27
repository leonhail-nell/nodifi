import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router';
import { DateFormat } from '../../constants';
import { LenderLogo } from '../common/LenderLogo.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

export const GroupLoansTable = ({ loans }: { loans: App.Crm.Collections.Data.Responses.LoanRowData[] }) => {
  const navigate = useNavigate();
  const columnHelper = createColumnHelper<App.Crm.Collections.Data.Responses.LoanRowData>();

  const handleClickLoanRow = useCallback(
    (row: App.Crm.Collections.Data.Responses.LoanRowData) => {
      return navigate(paths.applications.application.summary.deal.href(row.id));
    },
    [navigate]
  );

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Collections.Data.Responses.LoanRowData, any>[]>(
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
      columnHelper.accessor('lender', {
        header: 'Lender',
        size: 200,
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
      columnHelper.accessor('startDate', {
        header: 'Start Date',
        size: 150,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.startDate ? format(context.row.original.startDate, DateFormat.DAY_MONTH_YEAR) : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('maturityDate', {
        header: 'Maturity Date',
        size: 150,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.maturityDate
              ? format(context.row.original.maturityDate, DateFormat.DAY_MONTH_YEAR)
              : '-'}
          </Typography>
        ),
      }),

      createActionsDisplayColumn({
        getMenuItems: (row: App.Crm.Collections.Data.Responses.LoanRowData) => [
          {
            title: 'Edit',
            onClick: () => handleClickLoanRow(row),
          },
        ],
      }),
    ],
    [columnHelper, handleClickLoanRow]
  );

  return (
    <Stack spacing={1}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Loans</Typography>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'group-loans-table',
          },
        }}
        data={loans}
        columns={columns}
        rowConfig={{
          onClickRow: handleClickLoanRow,
        }}
      />
    </Stack>
  );
};
