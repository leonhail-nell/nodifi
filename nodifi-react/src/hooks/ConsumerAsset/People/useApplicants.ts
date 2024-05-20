import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useApplicants = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>({
    queryKey: ['useApplicants', application],
    queryFn: () => client.get(`applications/${application}/forms/people/applicants`),
    enabled: !!application,
  });
};
