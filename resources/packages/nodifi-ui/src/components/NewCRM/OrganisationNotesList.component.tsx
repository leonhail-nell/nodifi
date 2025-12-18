import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import { Box, Stack, Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

type NoteDataType = {
  note: string;
  visibility: string;
  owner: string;
  createdAt: string;
};

export const OrganisationNotesList = () => {
  const data = [
    {
      note: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin vehicula est risus, at ornare felis.',
      visibility: 'Public',
      owner: 'John Ultimo',
      createdAt: '01/01/2024 at 10:31am',
    },
    {
      note: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin vehicula est risus, at ornare felis.',
      visibility: 'Internal',
      owner: 'John Ultimo',
      createdAt: '01/01/2024 at 10:31am',
    },
  ];
  const columnHelper = createColumnHelper<NoteDataType>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<NoteDataType, any>[]>(
    () => [
      columnHelper.accessor('note', {
        id: 'note',
        header: 'Item',
        cell: ({ row }) => (
          <Stack direction={'row'} spacing={1} alignContent={'center'}>
            <Box
              sx={(theme) => ({ backgroundColor: theme.palette.grey[50], padding: 1, borderRadius: 2, maxHeight: 40 })}
            >
              <StickyNote2Outlined fontSize={'small'} />
            </Box>
            <Stack>
              <Typography variant={'body2'}>Note</Typography>
              <Typography>{row.original.note}</Typography>
            </Stack>
          </Stack>
        ),
        minSize: 200,
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('visibility', {
        id: 'visibility',
        header: 'Visibility',
        cell: ({ row }) => (
          <Typography
            sx={(theme) => ({ color: row.original.visibility === 'Public' ? theme.palette.info.main : 'inherit' })}
          >
            {row.original.visibility}
          </Typography>
        ),
        size: 100,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('owner', {
        header: 'Created By',
        size: 200,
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
