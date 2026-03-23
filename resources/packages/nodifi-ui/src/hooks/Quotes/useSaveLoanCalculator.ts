import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

type SaveLoanCalculatorRequest = {
  calculator?: string;
  input: AmortisationCalculatorFormSchemaType;
};

export const useSaveLoanCalculator = () => {
  return useMutation({
    mutationFn: ({ calculator, input }: SaveLoanCalculatorRequest) =>
      clientApi.patch(`loan-calculators/${calculator}`, input),
  });
};
