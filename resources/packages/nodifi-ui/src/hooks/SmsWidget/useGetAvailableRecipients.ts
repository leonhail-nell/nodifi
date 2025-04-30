import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetAvailableRecipients = (application?: string) => {
  return useQuery<App.SMS.Data.Responses.RecipientData[]>({
    queryKey: ['applications', application, 'sms', 'available-recipients'],
    queryFn: () => clientApi.get(`applications/${application}/sms/available-recipients`),
    enabled: !!application,
  });
};
