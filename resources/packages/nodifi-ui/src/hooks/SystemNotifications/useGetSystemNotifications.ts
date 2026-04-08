import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetSystemNotifications = () => {
  return useQuery<App.Data.SystemNotificationData[]>({
    queryKey: ['system-notifications'],
    queryFn: () => clientApi.get('system-notifications'),
    placeholderData: [],
    refetchInterval: 60_000,
    refetchIntervalInBackground: true,
  });
};
