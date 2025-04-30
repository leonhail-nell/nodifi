import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useReadOnlyRoleTree = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['applications', application, 'enablement', 'business-entities'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/business-entities`),
    enabled: !!application,
    ...options,
  });
};
