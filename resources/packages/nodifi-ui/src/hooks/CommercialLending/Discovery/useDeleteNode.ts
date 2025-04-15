import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useDeleteNode = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteNode'],
    mutationFn: ({ application, node }: { application?: string; node?: string }) =>
      client.delete(`applications/${application}/forms/role-tree/${node}`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
