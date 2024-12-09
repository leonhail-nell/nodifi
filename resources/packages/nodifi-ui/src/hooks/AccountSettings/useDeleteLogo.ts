import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteLogo = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: () => {
      return client.delete(`/account-settings/group/logo`);
    },
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['users', 'current-user'] }),
  });
};
