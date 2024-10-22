import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
