import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';

interface UpdateBankStatementsRequest {
  application: string;
  bankStatement: string;
}

export const useRevokeBankStatement = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UpdateBankStatementsRequest>({
    mutationFn: ({ application, bankStatement }: UpdateBankStatementsRequest) =>
      clientApi.post(`applications/${application}/enablement/bank-statements/${bankStatement}/revoke`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'enablement', 'bank-statements'] });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'configuration'],
      });
    },
  });
};
