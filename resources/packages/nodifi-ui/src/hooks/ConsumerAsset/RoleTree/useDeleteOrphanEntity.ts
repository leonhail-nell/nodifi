import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteOrphanEntityRequest = {
  application: string;
  id: string;
};

export const useDeleteOrphanEntity = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, id }: DeleteOrphanEntityRequest) =>
      clientApi.delete(`applications/${application}/forms/role-tree/orphans/${id}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.roleTree.orphans(application),
      });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.all(application),
      });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.availableContacts(application),
      });
    },
  });
};
