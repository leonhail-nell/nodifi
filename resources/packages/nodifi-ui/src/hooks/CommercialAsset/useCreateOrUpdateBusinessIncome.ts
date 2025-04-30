import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditBusinessIncomeType } from '../../pages/CommercialAsset/EditBusinessIncome.page';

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
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, business, data }: CreateOrUpdateBusinessIncomeRequest) =>
      clientApi.post(`applications/${application}/forms/incomes/business/${business}/income`, data),
    onSuccess: (_, { application }) => {
      onSuccess?.();
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'incomes'] });
    },
    onError: () => onError?.(),
  });
};
