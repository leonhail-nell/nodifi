import {
  LoanDetailsActions,
  LoanDetailsContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useGetLoanSpecificDetails,
} from '@nodifi/ui';
import { useParams } from 'react-router';

const LoanDetails = () => {
  const { application } = useParams();
  const { isLoading } = useGetLoanSpecificDetails(application, { throwOnError: true });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Loan Details'} endAdornment={<LoanDetailsActions />} />
      </PageHeader>
      <PageContent>
        <LoanDetailsContent />
      </PageContent>
    </PageContainer>
  );
};

export default LoanDetails;
