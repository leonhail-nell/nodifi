import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

type CreateLoanCalculatorRequest = {
  input: AmortisationCalculatorFormSchemaType;
};

export const useCreateLoanCalculator = () => {
  return useMutation({
    mutationFn: ({ input }: CreateLoanCalculatorRequest) =>
      clientApi.post<App.Calculators.Data.CalculatorData>(`loan-calculators`, input),
  });
};
