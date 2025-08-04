import Edit from '@mui/icons-material/Edit';
import RequestQuoteIcon from '@mui/icons-material/RequestQuote';
import StickyNote2OutlinedIcon from '@mui/icons-material/StickyNote2Outlined';
import { Button, Stack } from '@mui/material';
import { NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { useParams } from 'react-router-dom';
import { Modal } from '../../constants';
import { useApplication, useModal } from '../../hooks';
import { EditLenderSubmissionNotesDrawer } from './EditLenderSubmissionNotesDrawer/EditLenderSubmissionNotesDrawer.component';
import { EditLoanDetailsDrawer } from './EditLoanDetailsDrawer/EditLoanDetailsDrawer.component';
import { EditLoanPayoutDrawer } from './EditLoanPayoutDrawer.component';
import { FundingPositionTables } from './FundingPositionTables/FundingPositionTables.component';
import { LoanPayoutDetails } from './LoanPayoutDetails.component';
import { PrimaryLenderDetails } from './PrimaryLenderDetails.component';

export const LoanDetailsContent = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);

  const [open] = useModal(Modal.EditLoanDetailsDrawer);
  const [openLenderSubmissionNotesDrawer] = useModal(Modal.EditLenderSubmissionNotesDrawer);
  const [openLoanPayoutDrawer] = useModal(Modal.EditLoanPayoutDrawer);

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
