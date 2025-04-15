import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useUpdateRoleTree = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, consolidatedGroupName }: { application?: string; consolidatedGroupName: string }) =>
      client.patch(`applications/${application}/forms/role-tree`, { consolidatedGroupName }),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
