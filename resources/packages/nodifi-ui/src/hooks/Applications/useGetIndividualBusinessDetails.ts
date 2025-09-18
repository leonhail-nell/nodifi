import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualBusinessDetails = (
  application?: string,
  business?: string,
  options?: { useErrorBoundary: boolean },
  enabled?: boolean
) => {
  return useQuery<App.Enablement.Data.Responses.IndividualBusinessData>({
    queryKey: ['applications', application, 'enablement', 'business-entities', 'business', business],
    queryFn: () => clientApi.get(`applications/${application}/enablement/business-entities/business/${business}`),
    enabled: !!application && !!business && enabled,
    ...options,
  });
};
