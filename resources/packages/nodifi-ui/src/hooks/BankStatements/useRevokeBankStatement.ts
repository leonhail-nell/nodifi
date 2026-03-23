import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';

interface UpdateBankStatementsRequest {
  application: string;
  bankStatement: string;
}

export const useRevokeBankStatement = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UpdateBankStatementsRequest>({
    mutationFn: ({ application, bankStatement }: UpdateBankStatementsRequest) =>
      clientApi.post(`applications/${application}/enablement/bank-statements/${bankStatement}/revoke`),
  });
};
