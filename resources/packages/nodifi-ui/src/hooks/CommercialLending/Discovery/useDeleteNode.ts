import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteNode = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteNode'],
    mutationFn: ({ application, node }: { application?: string; node?: string }) =>
      clientApi.delete(`applications/${application}/forms/role-tree/${node}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.enquiry.all(application ?? ''),
      });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.roleTree.all(application ?? '') });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.roleTree.guarantors.all(application ?? ''),
      });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.details(application ?? '') });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.enablement.clientPortal(application ?? '') });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.calculators.availableScorecards(application ?? ''),
      });
    },
  });
};
