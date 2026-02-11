import { Button, Chip, Stack, Typography } from '@mui/material';
import { NodifiEnumKindsPart, NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { getKindById } from '@nodifi/utils';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { DateFormat } from '../../../constants';
import { LenderLogo } from '../../common/LenderLogo.component';
import { NodifiTable } from '../../common/NodifiTable/NodifiTable.component';
import { createActionsDisplayColumn } from '../../common/NodifiTable/helpers/createActionsDisplayColumn';

export const OrganisationRelatedApplicationTable = () => {
  const applications = [
    {
      id: '1',
      applicationGuid: '',
      roles: [NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.Guarantor],
      applicant: 'John Doe',
      description: 'Business Loan for Equipment',
      status: NodifiEnumValuesApplicationStatus.New,
      lender: 'Plenti',
      lastUpdated: '2023-10-01',
    },
    {
      id: '2',
      applicationGuid: '',
      roles: [NodifiEnumKindsPart.NonBorrowingSpouse],
      applicant: 'Jane Smith',
      description: 'Commercial Property Loan',
      status: NodifiEnumValuesApplicationStatus.New,
      lender: 'Aussie',
      lastUpdated: '2023-09-15',
    },
    {
      id: '3',
      applicationGuid: '',
      roles: [NodifiEnumKindsPart.Applicant],
      applicant: 'Mike Johnson',
      description: 'Working Capital Loan',
      status: NodifiEnumValuesApplicationStatus.New,
      lender: 'Prospa',
      lastUpdated: '2023-08-20',
    },
  ];
  const columnHelper = createColumnHelper<App.Crm.Individuals.Data.Responses.RelatedRowApplicationData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Individuals.Data.Responses.RelatedRowApplicationData, any>[]>(
    () => [
      columnHelper.accessor('roles', {
        header: 'Role Type',
        minSize: 200,
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'} spacing={1}>
            {context.getValue().map((value: string) => (
              <Chip key={value} label={getKindById(NodifiEnumKindsPart, value).name} variant="info" size="small" />
            ))}
          </Stack>
        ),
      }),
      columnHelper.accessor('applicant', {
        header: 'Applicant',
        minSize: 150,
      }),
      columnHelper.accessor('description', {
        header: 'Description',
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
    <Stack spacing={2}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Related Applications</Typography>
        <Button variant={'text'} color={'info'}>
          View all {`(${applications.length})`}
        </Button>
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
