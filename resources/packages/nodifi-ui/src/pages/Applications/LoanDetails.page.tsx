import { EditLoanDetailsDrawer, FundingPositionTables, PageLoader, PrimaryLenderDetails } from '@/components';
import { Modal } from '@/constants';
import { useGetLoanSpecificDetails, useModal } from '@/hooks';
import { Calculate, Edit } from '@mui/icons-material';
import { Button, Stack } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';

export const LoanDetails = () => {
  const { application } = useParams();
  const { isFetching } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });
  const navigate = useNavigate();

  const [open] = useModal(Modal.EditLoanDetailsDrawer);

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack paddingY={2} spacing={2}>
      <Stack spacing={2} direction={'row'}>
        <Button variant={'light'} color={'info'} startIcon={<Edit />} onClick={open}>
          Loan Details
        </Button>

        <Button
          variant={'light'}
          color={'info'}
          startIcon={<Calculate />}
          onClick={() => navigate('../loan-calculator')}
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
