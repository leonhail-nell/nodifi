import {
  DeleteQuoteDialog,
  EmptyCard,
  LayoutGrid,
  NavigationCard,
  PageContainer,
  PageHeader,
  PageTitle,
} from '@/components';
import { useDeleteQuote, useGetQuotes } from '@/hooks';
import { Delete, Edit, Person, Quiz } from '@mui/icons-material';
import { Stack } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';

export const CreateQuote = () => {
  const navigate = useNavigate();
  const quotes = useGetQuotes({ template: 1, rowsPerPage: 8 });
  const deleteQuote = useDeleteQuote();
  const [open, setOpen] = useState(false);
  const [selectedQuoteId, setSelectedQuoteId] = useState<string | undefined>();

  const handleClickOpen = useCallback(
    (id: string) => {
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

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Back',
        onClick: () => navigate('/quotes'),
      },
    ];
  }, [navigate]);

  return (
    <PageContainer size="sm">
      <PageHeader>
        <PageTitle title="Quote Estimates" actions={pageActions} />
      </PageHeader>

      <Stack spacing={2}>
        <Link to={'/quotes/wizard'}>
          <NavigationCard
            title={'Quote Wizard'}
            description={'Create a custom quote estimate.'}
            variant="outlined"
            icon={Quiz}
          />
        </Link>

        <LayoutGrid spacing={3} breakPoints={{ sm: 6 }}>
          {quotes.data?.data.map((template) => (
            <Link to={`/quotes/${template.id}`}>
              <NavigationCard
                key={template.id}
                title={template.name}
                description={template.description}
                type={'vertical'}
                icon={Person}
                sx={{ minHeight: '140px' }}
                noWrapText
                actions={[
                  {
                    icon: Edit,
                    title: 'Edit',
                    onClick: () => {
                      navigate(`/quotes/${template.id}/edit`);
                    },
                  },
                  {
                    icon: Delete,
                    title: 'Delete',
                    onClick: () => {
                      handleClickOpen(template.id);
                    },
                  },
                ]}
              />
            </Link>
          ))}

          {quotes.data?.data && quotes.data?.data.length < 8 && (
            <EmptyCard
              sx={{ minHeight: '140px' }}
              title={'Add New Template'}
              onClick={() => navigate('/quotes/create/template')}
            />
          )}
        </LayoutGrid>
      </Stack>

      <DeleteQuoteDialog open={open} handleCancel={() => setOpen(false)} handleDelete={handleDelete} isTemplate />
    </PageContainer>
  );
};
