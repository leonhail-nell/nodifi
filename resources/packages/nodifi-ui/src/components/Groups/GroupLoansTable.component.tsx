import { Button, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { LenderLogo } from '../common/LenderLogo.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

export const GroupLoansTable = ({ loans }: { loans: App.Crm.Collections.Data.Responses.LoanRowData[] }) => {
  const columnHelper = createColumnHelper<App.Crm.Collections.Data.Responses.LoanRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Collections.Data.Responses.LoanRowData, any>[]>(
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
        <Typography variant={'h4'}>Loans</Typography>
        <Button variant={'text'} color={'info'}>
          View all {`(${loans.length})`}
        </Button>
      </Stack>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'group-loans-table',
          },
        }}
        data={loans}
        columns={columns}
        rowConfig={{ onClickRow: () => {} }}
      />
    </Stack>
  );
};
