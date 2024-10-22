import { CreateQuoteRequest } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useEditQuote = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['editQuote'],
    mutationFn: (data: CreateQuoteRequest) => {
      return client.patch<App.Data.Quotes.QuoteSettingDetailedData, CreateQuoteRequest>(`quotes/${data.id}`, data);
    },
    onSuccess: (data) => {
      queryClient.setQueryData(['quotes', data.id], data);
    },
    onSettled: (data) => {
      queryClient.invalidateQueries(['quotes', data?.id]);
    },
  });
};
