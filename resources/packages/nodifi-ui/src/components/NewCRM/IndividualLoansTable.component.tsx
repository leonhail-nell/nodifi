import { Stack, Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { createActionsDisplayColumn, NodifiTable } from '..';
import { DateFormat } from '../../constants';
import { LenderLogo } from '../common/LenderLogo.component';

interface ApplicationType {
  id: string;
  description: string;
  assignedTo: string;
  product: string;
  startDate: string;
  lender: string;
  updatedAt: string;
}

export const IndividualLoansTable = () => {
  const applications: ApplicationType[] = [
    {
      id: '1234',
      description: '$80,000 2025 Toyota Supra',
      assignedTo: 'John Ultimo',
      product: 'Chattel Mortgage / SSA',
      lender: 'ANZ',
      startDate: '2025-10-30 11:23:24',
      updatedAt: '2025-10-30 11:23:24',
    },
    {
      id: '4567',
      description: '$80,000 2025 Toyota Supra',
      assignedTo: 'John Ultimo',
      product: 'Chattel Mortgage / SSA',
      lender: 'ANZ',
      startDate: '2025-10-30 11:23:24',
      updatedAt: '2025-10-29 11:23:24',
    },
  ];

  const columnHelper = createColumnHelper<ApplicationType>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<ApplicationType, any>[]>(
    () => [
      columnHelper.accessor('description', {
        header: 'Description',
        minSize: 260,
      }),
      columnHelper.accessor('assignedTo', {
        header: 'Assigned To',
        minSize: 150,
      }),
      columnHelper.accessor('product', {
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
      columnHelper.accessor('updatedAt', {
        header: 'Last Updated',
        size: 150,
        cell: (context) => (
          <Typography variant="small" noWrap>
            {context.row.original.updatedAt
              ? format(context.row.original.updatedAt, DateFormat.DAY_MONTH_YEAR_TIME)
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

  if (applications.length === 0) return null;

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
        data={applications}
        columns={columns}
        rowConfig={{ onClickRow: () => {} }}
      />
    </Stack>
  );
};
