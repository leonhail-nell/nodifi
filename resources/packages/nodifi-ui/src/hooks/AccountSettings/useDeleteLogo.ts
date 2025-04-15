import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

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
