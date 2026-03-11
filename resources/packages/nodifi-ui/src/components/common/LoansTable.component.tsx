import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications as applicationPaths } from '@nodifi/paths/shared/applications.paths';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';
import { DateFormat } from '../../constants';
import { LenderLogo } from './LenderLogo.component';
import { NodifiTable } from './NodifiTable/NodifiTable.component';

export const LoansTable = ({
  loans = [],
  showStartDate = true,
  showMaturityDate = true,
}: {
  loans?: App.Crm.Individuals.Data.Responses.LoanRowData[];
  showStartDate?: boolean;
  showMaturityDate?: boolean;
}) => {
  const navigate = useNavigate();
  const columnHelper = createColumnHelper<App.Crm.Individuals.Data.Responses.LoanRowData>();

  const startDateColumn = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.LoanRowData, null>[]>(
    () =>
      showStartDate
        ? [
            columnHelper.accessor('startDate', {
              header: 'Start Date',
              size: 150,
              cell: (context) => (
                <Typography variant="small" noWrap>
                  {context.row.original.startDate
                    ? format(context.row.original.startDate, DateFormat.DAY_MONTH_YEAR_TIME)
                    : '-'}
                </Typography>
              ),
            }),
          ]
        : [],
    [showStartDate, columnHelper]
  );
  const maturityDateColumn = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.LoanRowData, null>[]>(
    () =>
      showMaturityDate
        ? [
            columnHelper.accessor('maturityDate', {
              header: 'Maturity Date',
              size: 150,
              cell: (context) => (
                <Typography variant="small" noWrap>
                  {context.row.original.maturityDate
                    ? format(context.row.original.maturityDate, DateFormat.DAY_MONTH_YEAR_TIME)
                    : '-'}
                </Typography>
              ),
            }),
          ]
        : [],
    [showMaturityDate, columnHelper]
  );

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.LoanRowData, any>[]>(
    () => [
      columnHelper.accessor('description', {
        header: 'Description',
        minSize: 300,
      }),
      columnHelper.accessor('assignedTo', {
        header: 'Assigned To',
        minSize: 150,
      }),
      columnHelper.accessor('productType', {
        header: 'Product',
        size: 200,
        cell: ({ cell }) => t(cell.getValue(), { ns: 'applicationProductTypes' }),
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
              fallbackToOther={false}
            />
          </Stack>
        ),
      }),
      ...startDateColumn,
      ...maturityDateColumn,
    ],
    [columnHelper, startDateColumn, maturityDateColumn]
  );

  return (
    <Stack spacing={2}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Loans</Typography>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'loans-table',
          },
        }}
        data={loans}
        columns={columns}
        rowConfig={{
          onClickRow: (row) => navigate(applicationPaths.applications.application.summary.href(row.applicationGuid)),
        }}
      />
    </Stack>
  );
};
