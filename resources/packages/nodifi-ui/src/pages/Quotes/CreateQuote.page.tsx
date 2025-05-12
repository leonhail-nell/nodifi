import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import Person from '@mui/icons-material/Person';
import Quiz from '@mui/icons-material/Quiz';
import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import {
  DeleteDialog,
  EmptyCard,
  LayoutGrid,
  NavigationBack,
  NavigationCard,
  PageContainer,
  PageHeader,
  PageTitle,
} from '../../components';
import { Modal } from '../../constants';
import { useCurrentUser, useDeleteQuote, useGetQuoteTemplates, useModal } from '../../hooks';

export const CreateQuote = () => {
  const { data: currentUser } = useCurrentUser();
  const navigate = useNavigate();
  const quotes = useGetQuoteTemplates({ template: 1, user: currentUser?.user?.id, rowsPerPage: 8 });
  const deleteQuote = useDeleteQuote();
  const [setOpen, setClose, isOpen] = useModal(Modal.QuoteDeleteDialog);
  const [selectedQuoteId, setSelectedQuoteId] = useState<string | undefined>();

  const templates = useMemo(() => quotes.data?.pages.at(0)?.data ?? [], [quotes.data]);

  const handleClickOpen = useCallback(
    (id: string) => {
      setSelectedQuoteId(id);
      setOpen();
    },
    [setOpen, setSelectedQuoteId]
  );

  const handleDelete = useCallback(() => {
    deleteQuote.mutate(selectedQuoteId);
    setSelectedQuoteId(undefined);
    setClose();
  }, [setClose, setSelectedQuoteId, selectedQuoteId, deleteQuote]);

  return (
    <PageContainer size="sm">
      <PageHeader>
        <NavigationBack label="Quotes" buttonProps={{ onClick: () => navigate(`../`) }} />
        <PageTitle title="New Lender Comparison Wizard" />
      </PageHeader>

      <Stack spacing={2}>
        <Link to={'/quotes/wizard'}>
          <NavigationCard
            title={'Lender Comparison Wizard'}
            description={'Create a custom lender comparison.'}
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

      <DeleteDialog title={'Confirmation'} onCancel={setClose} onClose={setClose} onDelete={handleDelete} open={isOpen}>
        <Stack spacing={4}>
          <Typography>Are you sure you want to delete the quote?</Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};
