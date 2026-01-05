import { Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

type NoteDataType = {
  loanType: string;
  leadType: string;
  owner: string;
  createdAt: string;
};

export const IndividualMarketingList = () => {
  const data = [
    {
      loanType: 'test Loan Type',
      leadType: 'test lead type',
      owner: 'John Ultimo',
      createdAt: '01/01/2024 at 10:31am',
    },
    {
      loanType: 'test Loan Type',
      leadType: 'test lead type',
      owner: 'Joan Ultimo',
      createdAt: '01/01/2024 at 10:31am',
    },
  ];
  const columnHelper = createColumnHelper<NoteDataType>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<NoteDataType, any>[]>(
    () => [
      columnHelper.accessor('loanType', {
        id: 'Loan Type',
        header: 'Item',
        minSize: 200,
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('leadType', {
        id: 'Lead Type',
        header: 'Item',
        minSize: 200,
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('owner', {
        header: 'Created By',
        size: 200,
        cell: ({ row }) => <Typography variant={'small'}>{row.original.owner}</Typography>,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('createdAt', {
        header: 'Date and Time',
        size: 200,
        cell: ({ row }) => <Typography variant={'small'}>{row.original.createdAt}</Typography>,
        meta: {
          textOverflow: true,
        },
      }),
    ],
    [columnHelper]
  );

  return <NodifiTable data={data ?? []} columns={columns} />;
};
