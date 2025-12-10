import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

interface useGetGroupsProps {
  showArchived?: number;
}

export const useGetGroups = ({ showArchived }: useGetGroupsProps) => {
  return useQuery<Paginator<App.Crm.Collections.Data.Responses.CollectionRowData>>({
    queryKey: ['groups', showArchived],
    queryFn: () => clientApi.get('groups', { showArchived }),
  });
};
