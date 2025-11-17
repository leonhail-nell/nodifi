import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

type CreateLoanCalculatorRequest = {
  input: AmortisationCalculatorFormSchemaType;
};

export const useCreateLoanCalculator = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ input }: CreateLoanCalculatorRequest) =>
      clientApi.post<App.Calculators.Data.CalculatorData>(`loan-calculators`, input),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['quotes'] });
      queryClient.invalidateQueries({ queryKey: ['quotes-infinite'] });
      queryClient.invalidateQueries({ queryKey: ['loan-calculators'] });
    },
  });
};
