import { Chip, Stack, Typography } from '@mui/material';
import { applications as applicationPaths } from '@nodifi/paths/shared/applications.paths';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';
import { DateFormat } from '../../constants';
import { LenderLogo } from './LenderLogo.component';
import { NodifiTable } from './NodifiTable/NodifiTable.component';

type RelatedApplicationRowDataType =
  | App.Crm.Individuals.Data.Responses.RelatedRowApplicationData
  | App.Crm.Organisations.Data.Responses.RelatedApplicationRowData;

export const RelatedApplicationsTable = ({
  applications = [],
}: {
  applications:
    | App.Crm.Individuals.Data.Responses.RelatedRowApplicationData[]
    | App.Crm.Organisations.Data.Responses.RelatedApplicationRowData[];
}) => {
  const navigate = useNavigate();
  const columnHelper = createColumnHelper<RelatedApplicationRowDataType>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<RelatedApplicationRowDataType, any>[]>(
    () => [
      columnHelper.accessor('roles', {
        header: 'Role Type',
        minSize: 200,
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'} spacing={1} useFlexGap flexWrap={'wrap'}>
            {context.getValue().map((value: string) => (
              <Chip key={value} label={value} variant="info" size="small" />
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
              fallbackToOther={false}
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
              ? format(new Date(context.row.original.lastUpdated), DateFormat.DAY_MONTH_YEAR_TIME)
              : '-'}
          </Typography>
        ),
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
        rowConfig={{
          onClickRow: (row) => navigate(applicationPaths.applications.application.summary.href(row.applicationGuid)),
        }}
      />
    </Stack>
  );
};
