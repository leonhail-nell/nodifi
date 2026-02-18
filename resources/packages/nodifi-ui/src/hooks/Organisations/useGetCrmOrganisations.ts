import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

interface useGetCrmOrganisationsProps {
  view?: TypeOfCrmEnumsListViewOption;
  showArchived?: number;
  filter?: string;
  sort?: string;
  order?: 1 | 0 | -1;
  per_page: 20;
}

export const useGetCrmOrganisations = ({
  view,
  showArchived = 1,
  filter,
  sort,
  order,
  per_page,
}: useGetCrmOrganisationsProps) => {
  return useQuery<Paginator<App.Crm.Organisations.Data.Responses.OrganisationRowData>>({
    queryKey: ['organisations', view, showArchived, filter, sort, order, per_page],
    queryFn: () => clientApi.get('organisations', { view, showArchived, filter, sort, order, per_page }),
  });
};
