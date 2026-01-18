import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

export const useGetApplicableKeyContacts = (organisation?: string) => {
  return useQuery<Paginator<App.Crm.Organisations.Data.Responses.ApplicableEntityData>>({
    queryKey: ['organisations', organisation, 'home', 'applicable-key-contacts'],
    queryFn: () => clientApi.get(`organisations/${organisation}/home/applicable-key-contacts`),
  });
};
