import Calculate from '@mui/icons-material/Calculate';
import Edit from '@mui/icons-material/Edit';
import RequestQuoteIcon from '@mui/icons-material/RequestQuote';
import { Button, Stack } from '@mui/material';
import { EnumsApplicationsProductType, NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { useNavigate, useParams } from 'react-router-dom';
import {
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
  const navigate = useNavigate();

  const [open] = useModal(Modal.EditLoanDetailsDrawer);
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
        {applicationData?.status === NodifiEnumValuesApplicationStatus.ClosedWon && (
          <Button variant={'light'} color={'info'} startIcon={<RequestQuoteIcon />} onClick={openLoanPayoutDrawer}>
            Loan Payout
          </Button>
        )}
        <Button
          variant={'light'}
          color={'info'}
          startIcon={<Calculate />}
          onClick={() => navigate('../loan-calculator')}
          disabled={
            applicationData?.applicationUserContext?.isEditApplicationDisabled ||
            applicationData?.productType === EnumsApplicationsProductType.BusinessFunding
          }
        >
          Loan Calculator
        </Button>
      </Stack>

      <PrimaryLenderDetails />
      {applicationData?.status === NodifiEnumValuesApplicationStatus.ClosedWon && <LoanPayoutDetails />}
      <FundingPositionTables />
      <EditLoanDetailsDrawer />
      <EditLoanPayoutDrawer />
    </Stack>
  );
};
