import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { SendBankStatementRequestSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';
interface SendBankStatementsRequest {
  application?: string;
  data?: SendBankStatementRequestSchemaType;
}

export const useSendBankStatement = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, SendBankStatementsRequest>({
    mutationFn: ({ application, data }: SendBankStatementsRequest) =>
      clientApi.post(`applications/${application}/enablement/bank-statements`, data),
  });
};
