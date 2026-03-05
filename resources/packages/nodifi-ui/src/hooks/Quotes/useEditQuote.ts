import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateQuoteRequest } from './useCreateQuote';

export const useEditQuote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['editQuote'],
    mutationFn: (data: CreateQuoteRequest) => {
      return clientApi.patch<App.Data.Quotes.QuoteSettingDetailedData, CreateQuoteRequest>(`quotes/${data.id}`, data);
    },
    onSuccess: (data, { application }) => {
      queryClient.setQueryData(['quotes', data.id], data);
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'enablement', 'quotes'] });
    },
    onSettled: (data) => {
      queryClient.invalidateQueries({ queryKey: ['quotes', data?.id] });
    },
  });
};
