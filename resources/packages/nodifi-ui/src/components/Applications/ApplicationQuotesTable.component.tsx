import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import { Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsProductType } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router';
import { Modal, MuiColours } from '../../constants';
import { useApplicationQuotes, useDeleteApplicationQuote, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { StyledTableRow } from '../Tables/StyledTableRow.component';
import { ActionsMenu } from '../common/ActionsMenu.component';
import { DeleteDialog } from '../common/DeleteDialog.component';

const QuoteRow = ({
  row,
  onEditQuote,
  onDeleteQuote,
}: {
  row: App.Enablement.Quotes.Data.Responses.ApplicationQuoteIndexData;
  onEditQuote: (id: string) => void;
  onDeleteQuote: (id: string) => void;
}) => {
  const { id, name, lender, productType, loanAmount, balloon, term, createdAt } = row;

  const quoteActions = useMemo(() => {
    return [
      {
        icon: Edit,
        title: 'Edit',
        onClick: () => onEditQuote(id),
      },
      {
        icon: Delete,
        title: 'Delete',
        color: MuiColours.Error,
        onClick: () => onDeleteQuote(id),
      },
    ];
  }, [id, onEditQuote, onDeleteQuote]);

  return (
    <StyledTableRow key={id} noHover onClick={() => onEditQuote(id)}>
      <TableCell>{name}</TableCell>
      <TableCell>{lender}</TableCell>
      <TableCell>{productType}</TableCell>
      <TableCell>{loanAmount.currency}</TableCell>
      <TableCell>
        {productType === t(EnumsApplicationsProductType.InvestmentCommercialProperty, { ns: 'applicationProductTypes' })
          ? '-'
          : balloon.currency}
      </TableCell>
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
};

export const ApplicationQuotesTable = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { data: applicationQuotes, isSuccess } = useApplicationQuotes(application, {
    throwOnError: true,
  });

  const [applicationQuote, setApplicationQuote] = useState('');
  const { mutate: deleteApplicationQuote, isPending: isDeletingApplicationQuote } = useDeleteApplicationQuote();
  const [openDeleteModal, closeDeleteModal, isOpen] = useModal(Modal.DeleteDialog);
  const { addNotification } = useNotifications();

  const handleDeleteQuote = useCallback(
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

  return (
    <TableContainer data-testId={'quotes-table'}>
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
          {isSuccess &&
            application &&
            applicationQuotes.map((applicationQuote) => (
              <QuoteRow
                key={applicationQuote.id}
                row={applicationQuote}
                onDeleteQuote={handleDeleteQuote}
                onEditQuote={(id) => navigate(`./${id}`)}
              />
            ))}
        </TableBody>
      </Table>
      <DeleteDialog
        title="Delete"
        open={!!isOpen}
        description="Are you sure you want to delete this quote?"
        isLoading={isDeletingApplicationQuote}
        onDelete={handleDelete}
        onClose={() => closeDeleteModal()}
        onCancel={() => closeDeleteModal()}
      />
    </TableContainer>
  );
};
