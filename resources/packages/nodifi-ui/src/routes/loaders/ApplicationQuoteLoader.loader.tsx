import { useParams } from 'react-router-dom';
import { PageLoader } from '../../components';
import { useApplicationQuote } from '../../hooks';
import { EditLenderComparison, EditLoanCalculator } from '../../pages';

export const ApplicationQuoteLoader = () => {
  const { application, quote: id } = useParams();
  const { data: applicationQuote, isLoading } = useApplicationQuote(application, id, {
    useErrorBoundary: true,
  });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return applicationQuote?.loanCalculator ? <EditLoanCalculator /> : <EditLenderComparison />;
};
