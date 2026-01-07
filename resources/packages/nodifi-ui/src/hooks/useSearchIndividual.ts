import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

interface useSearchIndividualProps {
  group?: string;
  filter?: string;
}

export const useSearchIndividual = ({ group, filter }: useSearchIndividualProps) => {
  return useQuery<Paginator<App.Crm.Collections.Data.Responses.IndividualData>>({
    queryKey: ['groups', group, 'members', 'search', filter],
    queryFn: () => clientApi.get(`groups/${group}/members/search`, { filter }),
  });
};
