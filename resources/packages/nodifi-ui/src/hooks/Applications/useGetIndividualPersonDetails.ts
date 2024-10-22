import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualPersonDetails = (
  application?: string,
  person?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.IndividualPersonData>({
    queryKey: ['applications', application, 'enablement', 'person-entities', 'person', person],
    queryFn: () => client.get(`applications/${application}/enablement/business-entities/person/${person}`),
    enabled: !!application && !!person,
    ...options,
  });
};
