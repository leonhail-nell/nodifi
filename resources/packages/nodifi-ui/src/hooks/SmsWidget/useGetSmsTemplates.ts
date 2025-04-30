import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetSmsTemplates = (application?: string, peopleId?: string) => {
  return useQuery<App.SMS.Data.Responses.TemplateCategory[]>({
    queryKey: ['applications', application, 'sms', 'templates', peopleId],
    queryFn: () => clientApi.get(`applications/${application}/sms/templates`, { peopleId }),
    enabled: !!application && !!peopleId,
  });
};
