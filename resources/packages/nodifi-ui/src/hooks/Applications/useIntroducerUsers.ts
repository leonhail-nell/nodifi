import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseIntroducerUsersProps {
  groupId?: string | null;
}

export const useIntroducerUsers = ({ groupId }: UseIntroducerUsersProps) => {
  return useQuery<App.Crm.Deals.Data.Responses.IntroducerUserData[]>({
    queryKey: ['deals', 'introducer-users', groupId],
    queryFn: () => clientApi.get(`deals/introducer-users?groupId=${groupId}`),
    enabled: !!groupId,
    placeholderData: keepPreviousData,
  });
};
