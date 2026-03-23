import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useDeleteNode = () => {
  return useMutation({
    mutationKey: ['useDeleteNode'],
    mutationFn: ({ application, node }: { application?: string; node?: string }) =>
      clientApi.delete(`applications/${application}/forms/role-tree/${node}`),
  });
};
