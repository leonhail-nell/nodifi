import { LoanDetailsContent, PageContainer, PageContent, PageLoader, useGetLoanSpecificDetails } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const LoanDetails = () => {
  const { application } = useParams();
  const { isLoading } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageContent>
        <LoanDetailsContent />
      </PageContent>
    </PageContainer>
  );
};

export default LoanDetails;
