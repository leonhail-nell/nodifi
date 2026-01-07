import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface useGetGroupMembersProps {
  group?: string;
}

export const useGetGroupMembers = ({ group }: useGetGroupMembersProps) => {
  return useQuery<App.Crm.Collections.Data.Responses.CollectionMemberRowData[]>({
    queryKey: ['groups', group, 'members'],
    queryFn: () => clientApi.get(`groups/${group}/members`),
  });
};
