import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteLoanCalculator = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (id?: string) => clientApi.delete(`loan-calculators/${id}`),
    onSuccess: () => queryClient.resetQueries({ queryKey: ['quotes'] }),
  });
};
