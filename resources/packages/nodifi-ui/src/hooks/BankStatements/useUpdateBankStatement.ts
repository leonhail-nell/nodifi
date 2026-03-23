import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { SendBankStatementRequestSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

interface UpdateBankStatementsRequest {
  application?: string;
  bankStatementRequest?: string;
  data?: Pick<SendBankStatementRequestSchemaType, 'requestType' | 'statementPeriod' | 'business' | 'individuals'> & {
    notifyRecipient?: boolean;
  };
}

export const useUpdateBankStatement = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UpdateBankStatementsRequest>({
    mutationFn: ({ application, bankStatementRequest, data }: UpdateBankStatementsRequest) =>
      clientApi.patch(`applications/${application}/enablement/bank-statements/${bankStatementRequest}`, data),
  });
};
