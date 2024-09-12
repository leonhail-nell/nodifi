import {
  EditLoanDetailsDrawer,
  FundingPositionTables,
  LayoutGrid,
  PageContent,
  PageLoader,
  PrimaryLenderDetails,
} from '@/components';
import { Modal } from '@/constants';
import { useGetLoanSpecificDetails, useModal } from '@/hooks';
import { Calculate, Edit } from '@mui/icons-material';
import { Button } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';

export const LoanDetails = () => {
  const { application } = useParams();
  const { data: loan, isFetching } = useGetLoanSpecificDetails(application);
  const navigate = useNavigate();

  const [open] = useModal(Modal.EditLoanDetailsDrawer);

  if (!loan || isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContent spacing={2} marginBlock={2}>
      <LayoutGrid spacing={2} xs={4}>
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
      </LayoutGrid>

      <PrimaryLenderDetails lenderDetails={loan.lenderDetailsData} isSecured={!loan.isUnsecured} />

      <FundingPositionTables loan={loan} />

      <EditLoanDetailsDrawer loan={loan} />
    </PageContent>
  );
};
