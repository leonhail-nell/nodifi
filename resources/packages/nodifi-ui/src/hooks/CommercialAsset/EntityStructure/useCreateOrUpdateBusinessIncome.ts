import { EditBusinessIncomeType } from '@/pages/CommercialAsset/EditBusinessIncome.page';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type CreateOrUpdateBusinessIncomeRequest = {
  application?: string;
  business?: string;
  data: EditBusinessIncomeType;
};

type UseCreateOrUpdateBusinessIncome = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useCreateOrUpdateBusinessIncome = ({ onSuccess, onError }: UseCreateOrUpdateBusinessIncome = {}) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, business, data }: CreateOrUpdateBusinessIncomeRequest) =>
      client.post(`applications/${application}/forms/incomes/business/${business}/income`, data),
    onSuccess: (_data, { application, business }) => {
      queryClient.resetQueries({ queryKey: ['application', application, 'forms', 'incomes', 'business', business] });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
