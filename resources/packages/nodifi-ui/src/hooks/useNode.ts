import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useNode = (application?: string, node?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: queryKeys.applications.forms.roleTree.node.show(application ?? '', node ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/${node}`),
    enabled: !!node && !!application,
    ...options,
  });
};
