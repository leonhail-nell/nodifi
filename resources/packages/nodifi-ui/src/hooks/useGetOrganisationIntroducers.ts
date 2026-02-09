import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetOrganisationIntroducers = (organisation?: string, options?: { throwOnError?: boolean }) => {
  return useQuery<App.Crm.Organisations.Data.Responses.OrganisationIntroducerData>({
    queryKey: ['organisations', organisation, 'introducers'],
    queryFn: () => clientApi.get(`organisations/${organisation}/introducers`),
    enabled: !!organisation,
    ...options,
  });
};
