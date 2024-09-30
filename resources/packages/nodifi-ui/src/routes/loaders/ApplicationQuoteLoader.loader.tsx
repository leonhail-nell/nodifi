import { EditLenderComparison, EditLoanCalculator } from '@/pages';

export const ApplicationQuoteLoader = () => {
  // TODO: Load application quote in order to switch components based
  // on it's type.
  const isLenderComparison = true;

  return <>{isLenderComparison ? <EditLenderComparison /> : <EditLoanCalculator />}</>;
};
