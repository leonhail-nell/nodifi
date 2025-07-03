import Add from '@mui/icons-material/Add';
import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import {
  Button,
  CircularProgress,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  Typography,
} from '@mui/material';
import { memo, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { ActionsMenu, DeleteDialog, PageContentActions, StyledTableRow } from '../../components';
import { Modal, MuiColours } from '../../constants';
import { useApplicationQuotes, useDeleteApplicationQuote, useModal } from '../../hooks';
import { useNotifications } from '../../providers';

export const Quotes = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const {
    data: applicationQuotes,
    isSuccess,
    isLoading,
  } = useApplicationQuotes(application, {
    useErrorBoundary: true,
  });

  const [applicationQuote, setApplicationQuote] = useState('');
  const { mutate: deleteApplicationQuote, isLoading: isDeletingApplicationQuote } = useDeleteApplicationQuote();
  const [openDeleteModal, closeDeleteModal, isOpen] = useModal(Modal.DeleteDialog);
  const { addNotification } = useNotifications();

  const handleDeleteModal = useCallback(
    (applicationQuote: string) => {
      setApplicationQuote(applicationQuote);
      openDeleteModal();
    },
    [setApplicationQuote, openDeleteModal]
  );

  const handleDelete = useCallback(() => {
    if (!application) {
      addNotification({
        severity: 'error',
        description: 'Failed to delete quote.',
      });

      return;
    }

    deleteApplicationQuote(
      {
        application,
        applicationQuote,
      },
      {
        onSuccess: () => {
          closeDeleteModal();
          addNotification({
            severity: 'success',
            description: 'Quote deleted successfully.',
          });
        },
        onError: () => {
          closeDeleteModal();
          addNotification({
            severity: 'error',
            description: 'Failed to delete quote.',
          });
        },
      }
    );
  }, [application, applicationQuote, deleteApplicationQuote, addNotification, closeDeleteModal]);

  const handleEditQuote = useCallback(
    (applicationQuote: string) => {
      navigate(`./${applicationQuote}`);
    },
    [navigate]
  );

  const QuoteRow = memo(({ row }: { row: App.Enablement.Quotes.Data.Responses.ApplicationQuoteIndexData }) => {
    const { id, name, lender, productType, loanAmount, balloon, term, createdAt } = row;

    const quoteActions = useMemo(() => {
      return [
        {
          icon: Edit,
          title: 'Edit',
          onClick: () => handleEditQuote(id),
        },
        {
          icon: Delete,
          title: 'Delete',
          color: MuiColours.Error,
          onClick: () => handleDeleteModal(id),
        },
      ];
    }, [id]);

    return (
      <StyledTableRow key={id} noHover onClick={() => handleEditQuote(id)}>
        <TableCell>{name}</TableCell>
        <TableCell>{lender}</TableCell>
        <TableCell>{productType}</TableCell>
        <TableCell>{loanAmount.currency}</TableCell>
        <TableCell>{balloon.currency}</TableCell>
        <TableCell>{term}</TableCell>
        <TableCell>
          <Typography color="text.secondary" variant="small">
            {createdAt}
          </Typography>
        </TableCell>
        <TableCell size={'small'} width={60}>
          <ActionsMenu actions={quoteActions} />
        </TableCell>
      </StyledTableRow>
    );
  });

  return (
    <Stack spacing={2} marginY={2}>
      <PageContentActions>
        <Button
          data-testid={'AddApplicationQuotes'}
          variant="contained"
          color="primary"
          startIcon={<Add />}
          onClick={() => navigate('./new')}
        >
          Quote
        </Button>
      </PageContentActions>
      <TableContainer data-testid={'quotes-table'}>
        <Table>
          <TableHead>
            <StyledTableRow noCursor noHover>
              <TableCell>Name</TableCell>
              <TableCell>Lender</TableCell>
              <TableCell>Product Type</TableCell>
              <TableCell>Loan Amount</TableCell>
              <TableCell>Balloon</TableCell>
              <TableCell>Term</TableCell>
              <TableCell>Date Created</TableCell>
              <TableCell></TableCell>
            </StyledTableRow>
          </TableHead>

          <TableBody>
            {isLoading && (
              <StyledTableRow noHover noCursor noBorderBottom>
                <TableCell colSpan={8}>
                  <Stack flexDirection={'row'} justifyContent={'center'}>
                    <CircularProgress />
                  </Stack>
                </TableCell>
              </StyledTableRow>
            )}
            {!isLoading &&
              isSuccess &&
              application &&
              applicationQuotes.map((applicationQuote) => (
                <QuoteRow key={applicationQuote.id} row={applicationQuote} />
              ))}
            {!isLoading && applicationQuotes?.length === 0 && (
              <StyledTableRow noHover noCursor noBorderBottom>
                <TableCell colSpan={8} sx={{ textAlign: 'center' }}>
                  No quotes found
                </TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
      <DeleteDialog
        title="Delete"
        open={!!isOpen}
        description="Are you sure you want to delete this quote?"
        isLoading={isDeletingApplicationQuote}
        onDelete={handleDelete}
        onClose={() => closeDeleteModal()}
        onCancel={() => closeDeleteModal()}
      />
    </Stack>
  );
};
