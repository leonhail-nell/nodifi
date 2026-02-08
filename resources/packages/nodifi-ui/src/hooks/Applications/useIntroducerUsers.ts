import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseIntroducerUsersProps {
  organisationId?: string | null;
}

export const useIntroducerUsers = ({ organisationId }: UseIntroducerUsersProps) => {
  return useQuery<App.Crm.Deals.Data.Responses.IntroducerUserData[]>({
    queryKey: ['introducer-users', organisationId],
    queryFn: () => clientApi.get(`deals/introducer-users?organisationId=${organisationId}`),
    enabled: !!organisationId,
    placeholderData: keepPreviousData,
  });
};
