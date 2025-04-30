import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useUpdateRoleTree = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, consolidatedGroupName }: { application?: string; consolidatedGroupName: string }) =>
      clientApi.patch(`applications/${application}/forms/role-tree`, { consolidatedGroupName }),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
