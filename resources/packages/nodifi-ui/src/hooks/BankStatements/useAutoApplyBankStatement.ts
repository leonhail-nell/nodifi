import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';
interface useAutoApplyBankStatementRequest {
  application: string;
  person?: string;
}

export const useAutoApplyBankStatement = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, useAutoApplyBankStatementRequest>({
    mutationFn: ({ application }: useAutoApplyBankStatementRequest) =>
      clientApi.post(`applications/${application}/enablement/bank-statements/living/auto-apply`),
  });
};
