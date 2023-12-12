import { DeleteQuoteDialog, EmptyCard, NavigationCard } from '@/components';
import { useDeleteQuote, useGetQuotes } from '@/hooks';
import { Delete, Edit, Person, Quiz } from '@mui/icons-material';
import { Button, Container, Grid, Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';

export const CreateQuote = () => {
  const navigate = useNavigate();
  const quotes = useGetQuotes({ template: 1, rowsPerPage: 8 });
  const deleteQuote = useDeleteQuote();
  const [open, setOpen] = useState(false);
  const [selectedQuoteId, setSelectedQuoteId] = useState<number | undefined>();

  const handleClickOpen = useCallback(
    (id: number) => {
      setSelectedQuoteId(id);
      setOpen(true);
    },
    [setOpen, setSelectedQuoteId]
  );

  const handleDelete = useCallback(() => {
    deleteQuote.mutate(selectedQuoteId);
    setSelectedQuoteId(undefined);
    setOpen(false);
  }, [setOpen, setSelectedQuoteId, selectedQuoteId, deleteQuote]);

  return (
    <Container maxWidth={'sm'}>
      <Stack flexDirection={'row'} justifyContent={'space-between'} marginTop={6} marginBottom={3}>
        <Typography variant={'h2'}>Quote Estimate</Typography>
        <Link to={'/quotes'}>
          <Button variant={'contained'}>Back</Button>
        </Link>
      </Stack>
      <Link to={'/quotes/wizard'}>
        <NavigationCard
          sx={{ marginBottom: 6 }}
          title={'Quote Wizard'}
          description={'Create a custom quote estimate.'}
          variant="outlined"
          icon={Quiz}
        />
      </Link>
      <Grid container spacing={3}>
        {quotes.data?.data.map((template) => (
          <Grid item xs={6} key={template.id}>
            <NavigationCard
              title={template.name}
              description={template.description}
              type={'vertical'}
              icon={Person}
              sx={{ minHeight: '140px' }}
              noWrapText
              onClick={() => navigate(`/quotes/${template.id}`)}
              actions={[
                {
                  icon: Edit,
                  text: 'Edit',
                  onClick: () => {
                    navigate(`/quotes/${template.id}/edit`);
                  },
                },
                {
                  icon: Delete,
                  text: 'Delete',
                  onClick: () => {
                    handleClickOpen(template.id);
                  },
                },
              ]}
            />
          </Grid>
        ))}
        {quotes.data?.data && quotes.data?.data.length < 8 && (
          <Grid item xs={6}>
            <EmptyCard
              sx={{ minHeight: '140px' }}
              title={'Add New Template'}
              onClick={() => navigate('/quotes/create/template')}
            />
          </Grid>
        )}
      </Grid>
      <DeleteQuoteDialog open={open} handleCancel={() => setOpen(false)} handleDelete={handleDelete} isTemplate />
    </Container>
  );
};
