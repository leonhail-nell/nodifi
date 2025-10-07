import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { QueryKeys } from '../../../utils';

export const useDeleteNode = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteNode'],
    mutationFn: ({ application, node }: { application?: string; node?: string }) =>
      clientApi.delete(`applications/${application}/forms/role-tree/${node}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.forms.roleTree.all(application ?? '') });
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.forms.roleTree.guarantors.all(application ?? ''),
      });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.details(application ?? '') });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.enablement.clientPortal(application ?? '') });
    },
  });
};
