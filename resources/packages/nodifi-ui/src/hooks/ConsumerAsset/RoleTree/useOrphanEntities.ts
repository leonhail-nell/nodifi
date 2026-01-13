import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useOrphanEntities = (application?: string) => {
  return useQuery({
    queryKey: queryKeys.applications.forms.roleTree.orphans(application ?? ''),
    queryFn: () =>
      clientApi.get<App.ApplicationForms.RoleTree.Data.Responses.OrphanEntityData[]>(
        `applications/${application}/forms/role-tree/orphans`
      ),
    enabled: !!application,
  });
};
