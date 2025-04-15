import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import Person from '@mui/icons-material/Person';
import Quiz from '@mui/icons-material/Quiz';
import { Stack } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import {
  DeleteQuoteDialog,
  EmptyCard,
  LayoutGrid,
  NavigationBack,
  NavigationCard,
  PageContainer,
  PageHeader,
  PageTitle,
} from '../../components';
import { useCurrentUser, useDeleteQuote, useGetQuotes } from '../../hooks';

export const CreateQuote = () => {
  const { data: currentUser } = useCurrentUser();
  const navigate = useNavigate();
  const quotes = useGetQuotes({ template: 1, user: currentUser?.user?.id, rowsPerPage: 8 });
  const deleteQuote = useDeleteQuote();
  const [open, setOpen] = useState(false);
  const [selectedQuoteId, setSelectedQuoteId] = useState<string | undefined>();

  const templates = useMemo(() => quotes.data?.pages.at(0)?.data ?? [], [quotes.data]);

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

  return (
    <PageContainer size="sm">
      <PageHeader>
        <NavigationBack label="Quotes" buttonProps={{ onClick: () => navigate(`../`) }} />
        <PageTitle title="Quote Estimates" />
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
          {templates.map((template) => (
            <NavigationCard
              onClick={() => navigate(`/quotes/${template.id}`)}
              key={template.id}
              title={template.name}
              description={template.description}
              type={'vertical'}
              icon={Person}
              noWrapText
              sx={{ height: '100%' }}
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
          ))}

          {templates.length < 8 && (
            <EmptyCard
              title={'Add New Template'}
              onClick={() => navigate('/quotes/create/template')}
              sx={{ minHeight: '121px', height: '100%' }}
            />
          )}
        </LayoutGrid>
      </Stack>

      <DeleteQuoteDialog open={open} handleCancel={() => setOpen(false)} handleDelete={handleDelete} isTemplate />
    </PageContainer>
  );
};
