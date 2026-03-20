import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualAvailableRecipients = (individual?: string) => {
  return useQuery<App.SMS.Data.Responses.RecipientData[]>({
    queryKey: ['individuals', individual, 'sms', 'available-recipients'],
    queryFn: () => clientApi.get(`individuals/${individual}/sms/available-recipients`),
    enabled: !!individual,
  });
};
