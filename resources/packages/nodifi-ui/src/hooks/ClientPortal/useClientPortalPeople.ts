import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useClientPortalPeople = (application?: string) => {
  return useQuery<App.ClientPortal.Data.Responses.ClientPortalPeopleData[]>({
    queryKey: ['applications', application, 'enablement', 'client-portal', 'people'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/client-portal/people`),
    refetchOnMount: true,
  });
};
