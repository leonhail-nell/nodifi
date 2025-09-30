import { useParams } from 'react-router-dom';
import { LoanDetailsContent, PageContainer, PageContent, PageLoader } from '../../../../components';
import { useGetLoanSpecificDetails } from '../../../../hooks';

export const LoanDetails = () => {
  const { application } = useParams();
  const { isLoading } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer>
      <PageContent>
        <LoanDetailsContent />
      </PageContent>
    </PageContainer>
  );
};
export default LoanDetails;
