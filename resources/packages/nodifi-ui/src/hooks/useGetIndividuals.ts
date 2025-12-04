import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmIndividualsEnumIndividualListView } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

interface UseGetIndividualsProps {
  view?: TypeOfCrmIndividualsEnumIndividualListView;
  showArchived?: number;
}

export const useGetIndividuals = ({ view, showArchived }: UseGetIndividualsProps) => {
  return useQuery<Paginator<App.Crm.Individuals.Data.Responses.IndividualRowData>>({
    queryKey: ['individuals', view, showArchived],
    queryFn: () => clientApi.get('individuals', { view, showArchived }),
  });
};
