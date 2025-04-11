import { DeleteQuoteDialog, NavigationBack, PageContainer, PageHeader, PageTitle, SearchField } from '@/components';
import { DateFormat } from '@/constants';
import { useCurrentUser, useDeleteQuote, useGetQuotes } from '@/hooks';
import { useIntersectionObserver } from '@/hooks/common/useIntersectionObserver';
import Add from '@mui/icons-material/Add';
import DeleteForever from '@mui/icons-material/DeleteForever';
import {
  Box,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { EnumsCrm } from '@nodifi/types';
import currency from 'currency.js';
import { format, parseISO } from 'date-fns';
import { MouseEvent, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export const QuotesIndex = () => {
  const navigate = useNavigate();
  const deleteQuote = useDeleteQuote();
  const [filter, setFilter] = useState('');
  const [open, setOpen] = useState(false);
  const [selectedQuoteId, setSelectedQuoteId] = useState<string | undefined>();
  const { data: currentUser } = useCurrentUser();

  const quotes = useGetQuotes({
    filter,
    user: currentUser?.user?.id,
    template: 0,
  });

  const handleClickOpen = (id: string, e: MouseEvent) => {
    e.stopPropagation();
    setSelectedQuoteId(id);
    setOpen(true);
  };

  const handleDelete = useCallback(() => {
    deleteQuote.mutate(selectedQuoteId);
    setSelectedQuoteId(undefined);
    setOpen(false);
  }, [deleteQuote, setSelectedQuoteId, setOpen, selectedQuoteId]);

  const handleClickQuote = useCallback(
    (id: string) => {
      navigate(`../quotes/${id}`);
    },
    [navigate]
  );

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Quote',
        icon: Add,
        onClick: () => navigate('/quotes/create'),
      },
    ];
  }, [navigate]);

  const fetchMoreQuotes = useCallback(
    (isIntersecting: boolean) => {
      if (isIntersecting && !quotes.isFetchingNextPage) {
        quotes.fetchNextPage();
      }
    },
    [quotes]
  );

  const { ref: intersectionRef } = useIntersectionObserver(fetchMoreQuotes);

  return (
    <PageContainer>
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={currentUser?.user?.defaultGroup?.crm !== EnumsCrm.MyCRM}
        />

        <PageTitle title="Quote Estimates" actions={pageActions} />
      </PageHeader>

      <Stack direction="column" spacing={1}>
        <SearchField
          onSearch={(text) => setFilter(text)}
          endInputAdornment={
            <Stack direction="row" spacing={2} alignItems="center" justifyContent="space-between">
              <Typography variant="small" noWrap>
                {quotes.total}
                {quotes.total === 1 ? ' Result' : ' Results'}
              </Typography>
            </Stack>
          }
        />
        <TableContainer sx={{ flex: 1 }}>
          <Table data-testid="quotes-table" stickyHeader>
            <TableHead sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })}>
              <TableRow>
                <TableCell>Name</TableCell>
                <TableCell>Loan Type</TableCell>
                <TableCell align={'right'}>Amount required</TableCell>
                <TableCell>Date Created</TableCell>
                <TableCell>User</TableCell>
                <TableCell></TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {quotes.items.map((quote) => (
                <TableRow key={quote.id} sx={{ cursor: 'pointer' }} onClick={() => handleClickQuote(quote.id)}>
                  <TableCell>{quote.name}</TableCell>
                  <TableCell>
                    {quote.type} - {quote.assetType}
                  </TableCell>
                  <TableCell align={'right'}>{currency(quote.amountRequired).format()}</TableCell>
                  <TableCell>{format(parseISO(quote.createdAt), DateFormat.DAY_MONTH_YEAR)}</TableCell>
                  <TableCell>{quote.user}</TableCell>
                  <TableCell className="delete-cell" onClick={(e) => handleClickOpen(quote.id, e)}>
                    <DeleteForever color={'error'} sx={{ cursor: 'pointer' }} />
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
          <Box ref={intersectionRef} sx={{ marginTop: -37.5, height: 300, zIndex: -1, position: 'relative' }}></Box>
          {!quotes.hasNextPage && (
            <Box display="flex" justifyContent="center" alignItems="center" sx={{ height: 100 }}>
              <Typography color="text.secondary">Displaying all quotes.</Typography>
            </Box>
          )}
        </TableContainer>
      </Stack>

      <DeleteQuoteDialog open={open} handleCancel={() => setOpen(false)} handleDelete={() => handleDelete()} />
    </PageContainer>
  );
};
