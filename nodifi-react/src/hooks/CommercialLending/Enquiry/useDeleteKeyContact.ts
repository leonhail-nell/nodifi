import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteKeyContact = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (id?: string) => client.delete(`key-contacts/${id}`),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['getKeyContacts'] }),
  });
};
