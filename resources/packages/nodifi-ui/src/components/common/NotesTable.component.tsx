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

  const htmlToPlainText = useCallback((html: string): string => {
    // Create a temporary div to parse HTML
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;

    // Replace <br> tags with newline text nodes
    tempDiv.querySelectorAll('br').forEach((br) => {
      br.replaceWith(document.createTextNode('\n'));
    });

    // Replace block-level elements with their content plus newlines
    tempDiv.querySelectorAll('p, div, h1, h2, h3, h4, h5, h6, li, blockquote').forEach((element) => {
      const textContent = element.textContent || '';
      element.replaceWith(document.createTextNode(textContent + '\n'));
    });

    // Get the final text content
    const plainText = tempDiv.textContent || '';

    return plainText.trim();
  }, []);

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
          <Stack direction={'row'} spacing={1} alignContent={'center'}>
            <Box
              sx={(theme) => ({ backgroundColor: theme.palette.grey[50], padding: 1, borderRadius: 2, maxHeight: 40 })}
            >
              <StickyNote2Outlined fontSize={'small'} />
            </Box>
            <Stack sx={{ minWidth: 0, flex: 1 }}>
              <Typography variant={'body2'}>{row.original.subject}</Typography>
              <Typography
                sx={{
                  overflow: 'hidden',
                  textOverflow: 'ellipsis',
                  display: '-webkit-box',
                  WebkitLineClamp: 1,
                  WebkitBoxOrient: 'vertical',
                  whiteSpace: 'pre-line',
                  '& *': { margin: 0 },
                }}
              >
                {htmlToPlainText(row.original.content)}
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
    [columnHelper, htmlToPlainText]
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
