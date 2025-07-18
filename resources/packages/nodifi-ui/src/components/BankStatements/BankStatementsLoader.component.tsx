import { ReactNode } from 'react';
import { useParams } from 'react-router-dom';
import { useApplication } from '../../hooks';

interface BankStatementsLoaderProps {
  children: ReactNode;
}

export const BankStatementsLoader = ({ children }: BankStatementsLoaderProps) => {
  const { application } = useParams();
  const { data, isSuccess } = useApplication(application, { useErrorBoundary: true });

  return isSuccess &&
    data?.applicationUserContext?.isBankStatementsAvailable &&
    !data?.applicationUserContext?.isEditApplicationDisabled
    ? children
    : null;
};
