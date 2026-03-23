import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteOrphanEntityRequest = {
  application: string;
  id: string;
};

export const useDeleteOrphanEntity = () => {
  return useMutation({
    mutationFn: ({ application, id }: DeleteOrphanEntityRequest) =>
      clientApi.delete(`applications/${application}/forms/role-tree/orphans/${id}`),
  });
};
