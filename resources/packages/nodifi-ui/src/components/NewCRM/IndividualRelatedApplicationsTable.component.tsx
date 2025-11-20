import { Chip, Stack, Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { createActionsDisplayColumn, NodifiTable } from '..';
import { DateFormat } from '../../constants';
import { LenderLogo } from '../common/LenderLogo.component';

interface ApplicationType {
  id: string;
  roleType: string[];
  applicant: string;
  description: string;
  status: string;
  lender: string;
  updatedAt: string;
}

export const IndividualRelatedApplicationsTable = () => {
  const applications: ApplicationType[] = [
    {
      id: '1234',
      roleType: ['Trustee'],
      applicant: 'Wine Brothers',
      description: '$80,000 2025 Toyota Supra',
      status: 'Submitted',
      lender: 'ANZ',
      updatedAt: '2025-10-30 11:23:24',
    },
    {
      id: '4567',
      roleType: ['Accountant'],
      applicant: 'John Doe',
      description: '$80,000 2025 Toyota Supra',
      status: 'Submitted',
      lender: 'ANZ',
      updatedAt: '2025-10-29 11:23:24',
    },
  ];

  const columnHelper = createColumnHelper<ApplicationType>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<ApplicationType, any>[]>(
    () => [
      columnHelper.accessor('roleType', {
        header: 'Role Type',
        minSize: 200,
        cell: (context) => <Chip label={context.getValue()} variant="info" size="small" />,
      }),
      columnHelper.accessor('applicant', {
        header: 'Applicant',
        minSize: 150,
      }),
      columnHelper.accessor('description', {
        header: 'Product',
        size: 200,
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
        <Typography variant={'h4'}>Related Applications</Typography>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'related-applications-table',
          },
        }}
        data={applications}
        columns={columns}
        rowConfig={{ onClickRow: () => {} }}
      />
    </Stack>
  );
};
