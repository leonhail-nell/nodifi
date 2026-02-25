import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

interface UseGetIndividualsProps {
  view?: TypeOfCrmEnumsListViewOption;
  showArchived?: number;
  showOnlySoleTraders?: number;
  filter?: string;
  sort?: string;
  order?: 1 | 0 | -1;
  per_page?: 20;
}

export const useGetIndividuals = ({
  view,
  showArchived,
  showOnlySoleTraders,
  filter,
  sort,
  order,
  per_page,
}: UseGetIndividualsProps) => {
  return useQuery<Paginator<App.Crm.Individuals.Data.Responses.IndividualRowData>>({
    queryKey: ['individuals', view, showArchived, showOnlySoleTraders, filter, sort, order, per_page],
    queryFn: () =>
      clientApi.get('individuals', {
        view,
        showArchived,
        showOnlySoleTraders,
        filter,
        sort,
        order,
        per_page,
      }),
    placeholderData: keepPreviousData,
  });
};
