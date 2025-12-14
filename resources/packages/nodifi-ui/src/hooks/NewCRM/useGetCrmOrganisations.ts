import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

interface useGetCrmOrganisationsProps {
  showArchived?: number;
  filter?: string;
}

export const useGetCrmOrganisations = ({ showArchived = 1, filter }: useGetCrmOrganisationsProps) => {
  return useQuery<Paginator<App.Crm.Organisations.Data.Responses.OrganisationRowData>>({
    queryKey: ['organisations', showArchived, filter],
    queryFn: () => clientApi.get('organisations', { showArchived, filter }),
  });
};
