import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useDeleteQuote = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (id?: string) => client.delete(`quotes/${id}`),
    onSuccess: () => queryClient.resetQueries({ queryKey: ['quotes'] }),
  });
};
