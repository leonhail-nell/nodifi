import { ReactNode } from 'react';
import { useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useGetCalculator } from '../../../../hooks';

interface FeasibilityToolLoaderProps {
  children: ReactNode;
}

export const FeasibilityToolLoader = ({ children }: FeasibilityToolLoaderProps) => {
  const { application, calculator } = useParams();
  const { isFetching } = useGetCalculator(application, calculator, { useErrorBoundary: true });

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return children;
};
