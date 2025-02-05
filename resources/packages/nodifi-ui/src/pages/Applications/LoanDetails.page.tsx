import { EditLoanDetailsDrawer, FundingPositionTables, PageLoader, PrimaryLenderDetails } from '@/components';
import { Modal } from '@/constants';
import { useApplication, useGetLoanSpecificDetails, useModal } from '@/hooks';
import Calculate from '@mui/icons-material/Calculate';
import Edit from '@mui/icons-material/Edit';
import { Button, Stack } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';

export const LoanDetails = () => {
  const { application } = useParams();
  const { isLoading } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });
  const { data: applicationData } = useApplication(application);
  const navigate = useNavigate();

  const [open] = useModal(Modal.EditLoanDetailsDrawer);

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
          startIcon={<Calculate />}
          onClick={() => navigate('../loan-calculator')}
          disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
        >
          Loan Calculator
        </Button>
      </Stack>

      <PrimaryLenderDetails />
      <FundingPositionTables />
      <EditLoanDetailsDrawer />
    </Stack>
  );
};
