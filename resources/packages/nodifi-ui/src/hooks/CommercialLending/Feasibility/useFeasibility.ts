import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useFeasibility = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Feasibility.Data.FeasibilityData>({
    queryKey: ['applications', application, 'forms', 'feasibility'],
    queryFn: () => client.get(`applications/${application}/forms/feasibility`),
    enabled: !!application,
  });
};
