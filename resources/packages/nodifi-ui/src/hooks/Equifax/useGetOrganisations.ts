import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetOrganisations = (searchMethod?: string, searchValue?: string) => {
  return useQuery<App.Equifax.OrganisationIdentification.DTO.OrganisationData[]>({
    queryKey: ['equifax', 'organisation', searchMethod, searchValue],
    queryFn: () => clientApi.get(`equifax/organisations?searchValue=${searchValue}&searchMethod=${searchMethod}`),
    enabled: !!searchValue && !!searchMethod,
  });
};
