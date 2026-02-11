import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetOrganisation = (organisation?: string, enabled?: boolean) => {
  return useQuery<App.Crm.Organisations.Data.Responses.OrganisationData>({
    queryKey: ['organisations', organisation],
    queryFn: () => clientApi.get(`organisations/${organisation}`),
    enabled: !!organisation && enabled,
  });
};
