import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

interface useGetGroupsProps {
  showArchived?: number;
  filter?: string;
}

export const useGetGroups = ({ showArchived = 1, filter }: useGetGroupsProps) => {
  return useQuery<Paginator<App.Crm.Collections.Data.Responses.CollectionRowData>>({
    queryKey: ['groups', showArchived, filter],
    queryFn: () => clientApi.get('groups', { showArchived, filter }),
  });
};
