import { DeleteQuoteDialog, PageContainer, PageHeader, PageTitle, SearchField } from '@/components';
import { DateFormat } from '@/constants';
import { useDeleteQuote, useGetQuotes } from '@/hooks';
import { Add, DeleteForever } from '@mui/icons-material';
import { Stack, Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { grey } from '@mui/material/colors';
import currency from 'currency.js';
import { format, parseISO } from 'date-fns';
import { MouseEvent, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export const QuotesIndex = () => {
  const navigate = useNavigate();
  const quotes = useGetQuotes();
  const deleteQuote = useDeleteQuote();
  const [filter, setFilter] = useState('');
  const [open, setOpen] = useState(false);
  const [selectedQuoteId, setSelectedQuoteId] = useState<string | undefined>();

  const handleClickOpen = (id: string, e: MouseEvent) => {
    e.stopPropagation();
    setSelectedQuoteId(id);
    setOpen(true);
  };

  const handleDelete = () => {
    deleteQuote.mutate(selectedQuoteId);
    setSelectedQuoteId(undefined);
    setOpen(false);
  };

  const filteredQuotes =
    quotes.data?.data.filter(
      (quote) =>
        quote.name.toLowerCase().includes(filter.toLowerCase()) ||
        quote.type.toLowerCase().includes(filter.toLowerCase()) ||
        quote.user.toLowerCase().includes(filter.toLowerCase())
    ) ?? [];

  const handleClickQuote = (id: string) => {
    navigate(`../quotes/${id}`);
  };

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Quote',
        icon: Add,
        onClick: () => navigate('/quotes/create'),
      },
    ];
  }, [navigate]);

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Quote Estimates" actions={pageActions} />
      </PageHeader>

      <SearchField
        onSearch={(text) => setFilter(text)}
        endInputAdornment={
          <Stack direction="row" spacing={2} alignItems="center" justifyContent="space-between">
            <Typography variant="small" noWrap>
              {filteredQuotes.length}
              {filteredQuotes.length === 1 ? ' Result' : ' Results'}
            </Typography>
          </Stack>
        }
      />

      <Table data-testid="quotes-table">
        <TableHead sx={{ backgroundColor: grey[100] }}>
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
          {filteredQuotes.map((quote) => (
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

      <DeleteQuoteDialog open={open} handleCancel={() => setOpen(false)} handleDelete={() => handleDelete()} />
    </PageContainer>
  );
};
