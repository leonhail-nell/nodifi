import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { useApplications } from '../../hooks';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

export type Application = {
  name: string;
  owner: App.Data.Applications.UserData | null;
  product: string;
  requiredLoanAmount: string;
  statusStage: string;
  createdAt: string;
};

export const NewApplicationTableIndex = () => {
  const columnHelper = createColumnHelper<App.Data.Applications.ApplicationRowData>();

  const { data: applications } = useApplications(1, 100);

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Data.Applications.ApplicationRowData, any>[]>(
    () => [
      createSelectionColumn(),
      columnHelper.accessor('name', {
        header: 'App Name',
        cell: () => '123',
        minSize: 200,
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('owner.name', {
        id: 'owner',
        header: 'Assigned To',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('product', {
        header: 'Product',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('statusStage', {
        header: 'Status & Stage',
        size: 200,
      }),
      columnHelper.accessor('lender.name', {
        id: 'lender',
        header: 'Lender',
        size: 150,
      }),
      columnHelper.accessor('requiredLoanAmount.currency', {
        header: 'Required Amount',
        size: 150,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Created At',
        size: 150,
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated At',
        size: 150,
      }),
      createActionsDisplayColumn({
        getMenuItems: (application) => [
          {
            title: 'View',
            onClick: () => {
              console.log('View clicked:', application);
            },
          },
          {
            title: 'Change Assignee',
            onClick: () => {
              console.log('Change assignee:', application);
            },
          },
          {
            title: 'Duplicate',
            onClick: () => {
              console.log('Duplicate:', application);
            },
          },
        ],
      }),
    ],
    [columnHelper]
  );

  return <NodifiTable data={applications?.data ?? []} columns={columns} />;
};
