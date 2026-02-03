import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import { Box, Stack, Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { useOnInView } from 'react-intersection-observer';
import { NodifiTable } from './NodifiTable/NodifiTable.component';

interface NotesTableProps {
  notes: App.Crm.Data.Responses.NoteData[];
  onClickNote?: (note: App.Crm.Data.Responses.NoteData) => void;
  fetchNextPage?: () => void;
  hasNextPage?: boolean;
  isFetchingNextPage?: boolean;
  isLoading?: boolean;
  isError?: boolean;
}

export const NotesTable = ({
  notes,
  onClickNote,
  fetchNextPage,
  hasNextPage,
  isFetchingNextPage = false,
  isLoading = false,
  isError = false,
}: NotesTableProps) => {
  const columnHelper = createColumnHelper<App.Crm.Data.Responses.NoteData>();

  const fetchNextPageCallback = useCallback(() => {
    if (hasNextPage && !isFetchingNextPage && fetchNextPage) {
      fetchNextPage();
    }
  }, [fetchNextPage, hasNextPage, isFetchingNextPage]);

  const inViewRef = useOnInView((inView) => {
    if (inView) {
      fetchNextPageCallback();
    }
  });

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Data.Responses.NoteData, any>[]>(
    () => [
      columnHelper.accessor('content', {
        header: 'Item',
        cell: ({ row }) => (
          <Stack direction={'row'} spacing={1.5} alignContent={'center'}>
            <Box
              sx={(theme) => ({
                backgroundColor: theme.palette.blueGrey[50],
                padding: 1,
                borderRadius: 4,
                maxHeight: 40,
              })}
            >
              <StickyNote2Outlined />
            </Box>
            <Stack sx={{ minWidth: 0, flex: 1 }}>
              <Typography variant={'body2'}>{row.original.subject}</Typography>
              <Typography
                sx={{
                  overflow: 'hidden',
                  textOverflow: 'ellipsis',
                  whiteSpace: 'nowrap',
                }}
              >
                {row.original.contentSummary}
              </Typography>
            </Stack>
          </Stack>
        ),
        minSize: 200,
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('updatedBy', {
        header: 'Created By',
        size: 200,
        cell: ({ row }) => (
          <Typography>{row.original.updatedBy !== '' ? row.original.updatedBy : row.original.createdBy}</Typography>
        ),
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Date and Time',
        size: 200,
        cell: ({ row }) => (
          <Typography variant={'small'}>
            {format(new Date(row.original.updatedAt ?? row.original.createdAt ?? ''), "dd/MM/yyyy 'at' h:mmaaa")}
          </Typography>
        ),
        meta: {
          textOverflow: true,
        },
      }),
    ],
    [columnHelper]
  );

  return (
    <NodifiTable
      data={notes ?? []}
      columns={columns}
      rowConfig={{ onClickRow: onClickNote }}
      isLoading={isLoading}
      isFetchingNextPage={isFetchingNextPage}
      isError={isError}
      onScrollEnd={inViewRef}
    />
  );
};
