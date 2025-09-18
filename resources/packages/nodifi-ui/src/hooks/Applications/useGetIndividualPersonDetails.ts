import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualPersonDetails = (
  application?: string,
  person?: string,
  options?: { useErrorBoundary: boolean },
  enabled?: boolean
) => {
  return useQuery<App.Enablement.Data.Responses.IndividualPersonData>({
    queryKey: ['applications', application, 'enablement', 'person-entities', 'person', person],
    queryFn: () => clientApi.get(`applications/${application}/enablement/business-entities/person/${person}`),
    enabled: !!application && !!person && enabled,
    ...options,
  });
};
