import { DeleteQuoteDialog } from '@/components';
import { DateFormat } from '@/constants';
import { useDeleteQuote, useGetQuotes } from '@/hooks';
import { Add, DeleteForever, Search } from '@mui/icons-material';
import {
  Box,
  Button,
  Container,
  InputBase,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { grey } from '@mui/material/colors';
import currency from 'currency.js';
import { format, parseISO } from 'date-fns';
import { ChangeEvent, MouseEvent, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';

export const QuotesIndex = () => {
  const navigate = useNavigate();
  const quotes = useGetQuotes();
  const deleteQuote = useDeleteQuote();
  const [filter, setFilter] = useState('');
  const [open, setOpen] = useState(false);
  const [selectedQuoteId, setSelectedQuoteId] = useState<number | undefined>();

  const handleClickOpen = (id: number, e: MouseEvent) => {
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

  const handleClickQuote = (id: number) => {
    navigate(`../quotes/${id}`);
  };

  return (
    <>
      <Container maxWidth={'xl'}>
        <Stack flexDirection={'row'} justifyContent={'space-between'} marginTop={2} marginBottom={3}>
          <Typography variant={'h2'}>Quote Estimates</Typography>
          <Link to={'/quotes/create'}>
            <Button variant={'contained'} startIcon={<Add />}>
              Quote
            </Button>
          </Link>
        </Stack>
        <Stack display={'flex'} flexDirection={'row'} paddingY={2} paddingX={2}>
          <Box display={'flex'} justifyContent={'center'} alignItems={'center'}>
            <Search />
          </Box>
          <InputBase
            fullWidth
            value={filter}
            onChange={(e: ChangeEvent<HTMLInputElement>) => setFilter(e.target.value)}
            sx={{ marginLeft: 1 }}
            placeholder="Search"
          />
        </Stack>
        <Box marginBottom={4}>
          <Table>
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
                  <TableCell sx={{ fontWeight: 400 }}>{quote.name}</TableCell>
                  <TableCell sx={{ fontWeight: 400 }}>
                    {quote.type} - {quote.assetType}
                  </TableCell>
                  <TableCell align={'right'} sx={{ fontWeight: 400 }}>
                    {currency(quote.amountRequired).format()}
                  </TableCell>
                  <TableCell sx={{ fontWeight: 400 }}>
                    {format(parseISO(quote.createdAt), DateFormat.DAY_MONTH_YEAR)}
                  </TableCell>
                  <TableCell sx={{ fontWeight: 400 }}>{quote.user}</TableCell>
                  <TableCell className="delete-cell" onClick={(e) => handleClickOpen(quote.id, e)}>
                    <DeleteForever color={'error'} sx={{ cursor: 'pointer' }} />
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </Box>
        <DeleteQuoteDialog open={open} handleCancel={() => setOpen(false)} handleDelete={() => handleDelete()} />
      </Container>
    </>
  );
};
