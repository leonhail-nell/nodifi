import { CreateQuoteRequest } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useEditQuote = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (data: CreateQuoteRequest) =>
      client.patch<App.Data.Quotes.QuoteSettingDetailedData, CreateQuoteRequest>(`quotes/${data.id}`, data),
    onSuccess: (data: App.Data.Quotes.QuoteSettingDetailedData) =>
      queryClient.invalidateQueries({ queryKey: ['useGetQuote', data.id] }),
  });
};
