import { Button, Stack, Typography } from '@mui/material';
import { EnumsApplicationsProductType } from '@nodifi/types';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { DateFormat } from '../../../constants';
import { LenderLogo } from '../../common/LenderLogo.component';
import { NodifiTable } from '../../common/NodifiTable/NodifiTable.component';
import { createActionsDisplayColumn } from '../../common/NodifiTable/helpers/createActionsDisplayColumn';

export const OrganisationLoansTable = () => {
  const data = [
    {
      id: '1',
      applicationGuid: '',
      description: 'Business Loan for Equipment',
      assignedTo: 'John Doe',
      productType: EnumsApplicationsProductType.ChattelMortgageSSA,
      lender: 'plenti',
      startDate: '2022-01-15',
      maturityDate: '2025-01-15',
    },
    {
      id: '1',
      applicationGuid: '',
      description: 'Business Loan for Equipment',
      assignedTo: 'John Doe',
      productType: EnumsApplicationsProductType.ChattelMortgageSSA,
      lender: 'plenti',
      startDate: '2022-01-15',
      maturityDate: '2025-01-15',
    },
    {
      id: '1',
      applicationGuid: '',
      description: 'Business Loan for Equipment',
      assignedTo: 'John Doe',
      productType: EnumsApplicationsProductType.ChattelMortgageSSA,
      lender: 'plenti',
      startDate: '2022-01-15',
      maturityDate: '2025-01-15',
    },
  ];
  const columnHelper = createColumnHelper<App.Crm.Individuals.Data.Responses.LoanRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.LoanRowData, any>[]>(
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
      columnHelper.accessor('maturityDate', {
        header: 'Last Updated',
        size: 150,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.maturityDate
              ? format(context.row.original.maturityDate, DateFormat.DAY_MONTH_YEAR_TIME)
              : '-'}
          </Typography>
        ),
      }),
      createActionsDisplayColumn({
        getMenuItems: () => [
          {
            title: 'Edit',
            onClick: () => {},
          },
          {
            title: 'Delete',
            color: 'error',
            onClick: () => {},
          },
        ],
      }),
    ],
    [columnHelper]
  );

  return (
    <Stack spacing={2}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Loans</Typography>
        <Button variant={'text'} color={'info'}>
          View all {`(${data.length})`}
        </Button>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'loans-table',
          },
        }}
        data={data}
        columns={columns}
        rowConfig={{ onClickRow: () => {} }}
      />
    </Stack>
  );
};
