import Edit from '@mui/icons-material/Edit';
import RequestQuoteIcon from '@mui/icons-material/RequestQuote';
import StickyNote2OutlinedIcon from '@mui/icons-material/StickyNote2Outlined';
import { Button, Stack } from '@mui/material';
import { NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { useParams } from 'react-router-dom';
import {
  EditLenderSubmissionNotesDrawer,
  EditLoanDetailsDrawer,
  EditLoanPayoutDrawer,
  FundingPositionTables,
  LoanPayoutDetails,
  PageLoader,
  PrimaryLenderDetails,
} from '../../components';
import { Modal } from '../../constants';
import { useApplication, useGetLoanSpecificDetails, useModal } from '../../hooks';

export const LoanDetails = () => {
  const { application } = useParams();
  const { isLoading } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });
  const { data: applicationData } = useApplication(application);

  const [open] = useModal(Modal.EditLoanDetailsDrawer);
  const [openLenderSubmissionNotesDrawer] = useModal(Modal.EditLenderSubmissionNotesDrawer);
  const [openLoanPayoutDrawer] = useModal(Modal.EditLoanPayoutDrawer);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack paddingY={2} spacing={2}>
      <Stack spacing={2} direction={'row'}>
        <Button
          variant={'light'}
          color={'info'}
          startIcon={<Edit />}
          onClick={open}
          disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
        >
          Loan Details
        </Button>
        <Button
          variant={'light'}
          color={'info'}
          startIcon={<StickyNote2OutlinedIcon />}
          onClick={openLenderSubmissionNotesDrawer}
          disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
        >
          Lender Notes
        </Button>
        {applicationData?.status === NodifiEnumValuesApplicationStatus.ClosedWon && (
          <Button
            variant={'light'}
            color={'info'}
            startIcon={<RequestQuoteIcon />}
            onClick={openLoanPayoutDrawer}
            disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
          >
            Loan Payout
          </Button>
        )}
      </Stack>

      <PrimaryLenderDetails />
      {applicationData?.status === NodifiEnumValuesApplicationStatus.ClosedWon && <LoanPayoutDetails />}
      <FundingPositionTables />
      <EditLoanDetailsDrawer />
      <EditLenderSubmissionNotesDrawer />
      <EditLoanPayoutDrawer />
    </Stack>
  );
};
