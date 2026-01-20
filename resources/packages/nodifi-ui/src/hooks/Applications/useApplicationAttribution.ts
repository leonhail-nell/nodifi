import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface UseApplicationAttributionOptions {
  applicationGuid?: string;
  enabled?: boolean;
}

export const useApplicationAttribution = ({ applicationGuid, enabled = true }: UseApplicationAttributionOptions) => {
  return useQuery<App.Data.Applications.ApplicationAttributionData>({
    queryKey: ['applications', applicationGuid, 'attribution'],
    queryFn: () => clientApi.get(`applications/${applicationGuid}/attribution`),
    enabled: enabled && !!applicationGuid,
  });
};
