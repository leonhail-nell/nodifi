import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';
import { QueryKeys } from '../../utils';
interface useAutoApplyBankStatementRequest {
  application: string;
  person?: string;
}

export const useAutoApplyBankStatement = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, useAutoApplyBankStatementRequest>({
    mutationFn: ({ application }: useAutoApplyBankStatementRequest) =>
      clientApi.post(`applications/${application}/enablement/bank-statements/living/auto-apply`),
    onSuccess: (_, { application, person }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'expenses', 'living'] });
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.forms.people.expensesLiving(application, person ?? ''),
      });
    },
  });
};
