import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useDeleteLoanCalculator = () => {
  return useMutation({
    mutationFn: (id?: string) => clientApi.delete(`loan-calculators/${id}`),
  });
};
