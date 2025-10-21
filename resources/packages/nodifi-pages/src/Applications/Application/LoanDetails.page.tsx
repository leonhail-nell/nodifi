import { LoanDetailsContent, PageContainer, PageContent, PageLoader, useGetLoanSpecificDetails } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const LoanDetails = () => {
  const { application } = useParams();
  const { isLoading } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'}>
      <PageContent>
        <LoanDetailsContent />
      </PageContent>
    </PageContainer>
  );
};

export const Component = LoanDetails;
export default LoanDetails;
