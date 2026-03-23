import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ExpensesSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

type EditPreferencesAndPrioritiesRequest = {
  application: string;
  person?: string;
  data: ExpensesSchemaType;
};

export const useEditBankStatementMonthlyLivingExpenses = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, EditPreferencesAndPrioritiesRequest>({
    mutationFn: ({ application, data }: EditPreferencesAndPrioritiesRequest) =>
      clientApi.patch(`applications/${application}/forms/expenses/living`, {
        ...data.propertyExpenses,
        ...data.utilitiesAndCommunications,
        ...data.insurances,
        ...data.education,
        ...data.vehicleRunningCosts,
        ...data.otherGeneralLiving,
      }),
  });
};
