import { Button, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications as applicationPaths } from '@nodifi/paths/shared/applications.paths';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';
import { DateFormat } from '../../constants';
import { LenderLogo } from './LenderLogo.component';
import { NodifiTable } from './NodifiTable/NodifiTable.component';

export const ApplicationsTable = ({
  applications = [],
  totalCount = 0,
  onClickViewAll,
}: {
  applications?: App.Crm.Data.Responses.ApplicationRowData[];
  totalCount?: number;
  onClickViewAll?: () => void;
}) => {
  const navigate = useNavigate();
  const columnHelper = createColumnHelper<App.Crm.Data.Responses.ApplicationRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Data.Responses.ApplicationRowData, any>[]>(
    () => [
      columnHelper.accessor('enquiryReference', {
        header: 'Enquiry #',
        minSize: 100,
      }),
      columnHelper.accessor('description', {
        header: 'Description',
        minSize: 280,
      }),
      columnHelper.accessor('assignedTo', {
        header: 'Assigned To',
        minSize: 180,
      }),
      columnHelper.accessor('productType', {
        header: 'Product',
        size: 200,
        cell: ({ cell }) => t(cell.getValue(), { ns: 'applicationProductTypes' }),
      }),
      columnHelper.accessor('status', {
        header: 'Status',
        size: 100,
      }),
      columnHelper.accessor('lender', {
        header: 'Lender',
        size: 90,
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

  return (
    <Stack spacing={2}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Applications</Typography>
        {!!totalCount && (
          <Button variant={'text'} color={'info'} onClick={onClickViewAll}>
            View All ({totalCount})
          </Button>
        )}
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'applications-table',
          },
        }}
        data={applications}
        columns={columns}
        rowConfig={{ onClickRow: (row) => navigate(applicationPaths.applications.application.summary.href(row.guid)) }}
      />
    </Stack>
  );
};
