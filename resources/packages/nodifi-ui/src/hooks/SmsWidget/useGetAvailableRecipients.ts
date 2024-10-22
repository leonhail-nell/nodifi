import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetAvailableRecipients = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.SMS.Data.Responses.RecipientData[]>({
    queryKey: ['applications', application, 'sms', 'available-recipients'],
    queryFn: () => client.get(`applications/${application}/sms/available-recipients`),
    enabled: !!application,
  });
};
