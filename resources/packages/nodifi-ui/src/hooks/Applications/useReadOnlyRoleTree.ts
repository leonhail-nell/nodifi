import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useReadOnlyRoleTree = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['applications', application, 'enablement', 'business-entities'],
    queryFn: () => client.get(`applications/${application}/enablement/business-entities`),
    enabled: !!application,
    ...options,
  });
};
