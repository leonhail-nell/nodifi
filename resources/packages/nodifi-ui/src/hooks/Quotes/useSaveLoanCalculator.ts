import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

type SaveLoanCalculatorRequest = {
  calculator?: string;
  input: AmortisationCalculatorFormSchemaType;
};

export const useSaveLoanCalculator = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ calculator, input }: SaveLoanCalculatorRequest) =>
      clientApi.patch(`loan-calculators/${calculator}`, input),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['quotes'] });
      queryClient.invalidateQueries({ queryKey: ['quotes-infinite'] });
      queryClient.invalidateQueries({ queryKey: ['loan-calculators'] });
    },
  });
};
