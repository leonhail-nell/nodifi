import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetOrganisationHome = (organisation: string) => {
  return useQuery<App.Crm.Organisations.Data.Responses.HomeData>({
    queryKey: ['organisations', organisation, 'home'],
    queryFn: () => clientApi.get(`organisations/${organisation}/home`),
    enabled: !!organisation,
  });
};
