import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteNode = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteNode'],
    mutationFn: ({ application, node }: { application?: string; node?: string }) =>
      clientApi.delete(`applications/${application}/forms/role-tree/${node}`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
