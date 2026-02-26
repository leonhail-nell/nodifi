import { Stack } from '@mui/material';
import { NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { useParams } from 'react-router';
import { useApplication } from '../../hooks';
import { EditLenderSubmissionNotesDrawer } from './EditLenderSubmissionNotesDrawer/EditLenderSubmissionNotesDrawer.component';
import { EditLoanDetailsDrawer } from './EditLoanDetailsDrawer/EditLoanDetailsDrawer.component';
import { EditLoanPayoutDrawer } from './EditLoanPayoutDrawer.component';
import { FundingPositionTables } from './FundingPositionTables/FundingPositionTables.component';
import { LoanPayoutDetails } from './LoanPayoutDetails.component';
import { PrimaryLenderDetails } from './PrimaryLenderDetails.component';

export const LoanDetailsContent = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);

  return (
    <Stack spacing={2}>
      <PrimaryLenderDetails />
      {applicationData?.status === NodifiEnumValuesApplicationStatus.ClosedWon && <LoanPayoutDetails />}
      <FundingPositionTables />
      <EditLoanDetailsDrawer />
      <EditLenderSubmissionNotesDrawer />
      <EditLoanPayoutDrawer />
    </Stack>
  );
};
