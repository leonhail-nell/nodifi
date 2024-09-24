import { EditLenderComparison, EditLoanCalculator } from '@/pages';

export const EditApplicationQuote = () => {
  // TODO: Get application quote from hook.
  const isLenderComparison = Math.random() > 0.5;

  return <>{isLenderComparison ? <EditLenderComparison /> : <EditLoanCalculator />}</>;
};
