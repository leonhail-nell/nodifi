import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { SendBankStatementRequestSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';
interface SendBankStatementsRequest {
  application?: string;
  data?: SendBankStatementRequestSchemaType;
}

export const useSendBankStatement = () => {
  const queryClient = useQueryClient();
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, SendBankStatementsRequest>({
    mutationFn: ({ application, data }: SendBankStatementsRequest) =>
      clientApi.post(`applications/${application}/enablement/bank-statements`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'enablement', 'bank-statements'] });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'configuration'],
      });
    },
  });
};
