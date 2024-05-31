import { PageLoader } from '@/components';
import { useGetCalculator } from '@/hooks/Calculators/useGetCalculator';
import { ReactNode } from 'react';
import { useParams } from 'react-router-dom';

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
