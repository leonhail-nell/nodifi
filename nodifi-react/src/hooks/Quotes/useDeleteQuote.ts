import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteQuote = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (id?: string) => client.delete(`quotes/${id}`),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useInfiniteQuotes'] }),
  });
};
