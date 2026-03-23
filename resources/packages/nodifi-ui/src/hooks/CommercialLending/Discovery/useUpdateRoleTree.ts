import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useUpdateRoleTree = () => {
  return useMutation({
    mutationFn: ({ application, consolidatedGroupName }: { application?: string; consolidatedGroupName: string }) =>
      clientApi.patch(`applications/${application}/forms/role-tree`, { consolidatedGroupName }),
  });
};
