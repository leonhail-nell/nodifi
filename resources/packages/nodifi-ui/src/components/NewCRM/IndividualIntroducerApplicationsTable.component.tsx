import { Button, Stack, Typography } from '@mui/material';
import { EnumsApplicationsProductType, NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { DateFormat } from '../../constants';
import { LenderLogo } from '../common/LenderLogo.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

export const IndividualIntroducerApplicationsTable = () => {
  const applications = [
    {
      id: '1',
      guid: '',
      description: 'Business Loan for Equipment',
      assignedTo: 'John Doe',
      status: NodifiEnumValuesApplicationStatus.New,
      productType: EnumsApplicationsProductType.ChattelMortgageSSA,
      lender: 'plenti',
      lastUpdated: '2023-10-01',
    },
    {
      id: '2',
      guid: '',
      description: 'Commercial Property Loan',
      assignedTo: 'Jane Smith',
      status: NodifiEnumValuesApplicationStatus.New,
      productType: EnumsApplicationsProductType.ConsumerLoan,
      lender: 'Aussie',
      lastUpdated: '2023-09-15',
    },
    {
      id: '3',
      guid: '',
      description: 'Working Capital Loan',
      assignedTo: 'Mike Johnson',
      status: NodifiEnumValuesApplicationStatus.New,
      productType: EnumsApplicationsProductType.ChattelMortgageSSA,
      lender: 'Prospa',
      lastUpdated: '2023-08-20',
    },
  ];
  const columnHelper = createColumnHelper<App.Crm.Individuals.Data.Responses.ApplicationRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.ApplicationRowData, any>[]>(
    () => [
      columnHelper.accessor('description', {
        header: 'Purchase',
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
      columnHelper.accessor('status', {
        header: 'Status & Stage',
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
    <Stack spacing={1}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Applications</Typography>
        <Button variant={'text'} color={'info'}>
          View all {`(${applications.length})`}
        </Button>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'applications-table',
          },
        }}
        data={applications}
        columns={columns}
        rowConfig={{ onClickRow: () => {} }}
      />
    </Stack>
  );
};
