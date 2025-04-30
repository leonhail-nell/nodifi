import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteLogo = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: () => {
      return clientApi.delete(`/account-settings/group/logo`);
    },
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['users', 'current-user'] }),
  });
};
