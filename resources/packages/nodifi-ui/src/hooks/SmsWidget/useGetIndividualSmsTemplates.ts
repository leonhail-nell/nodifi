import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualSmsTemplates = (individualId?: string) => {
  return useQuery<App.SMS.Data.Responses.TemplateCategory[]>({
    queryKey: ['individuals', individualId, 'sms', 'templates'],
    queryFn: () => clientApi.get(`individuals/${individualId}/sms/templates`),
    enabled: !!individualId,
  });
};
