import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';

type CreateInvestmentPropertyRequest = {
  application: string;
  data: AssetsAndLiabilitiesPropertyInvestmentFormSchemaType;
};

export const useCreateInvestmentProperty = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateInvestmentPropertyRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/investment-properties`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.assetAndLiabilities.all(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.expenses.living(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.all(application) });
    },
  });
};
