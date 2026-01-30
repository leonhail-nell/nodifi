import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmIndividualsEnumIndividualListView } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

interface UseGetIndividualsProps {
  view?: TypeOfCrmIndividualsEnumIndividualListView;
  showArchived?: number;
  filter?: string;
}

export const useGetIndividuals = ({ view, showArchived, filter }: UseGetIndividualsProps) => {
  return useQuery<Paginator<App.Crm.Individuals.Data.Responses.IndividualRowData>>({
    queryKey: ['individuals', view, showArchived, filter],
    queryFn: () => clientApi.get('individuals', { view, showArchived, filter }),
    placeholderData: keepPreviousData,
  });
};
