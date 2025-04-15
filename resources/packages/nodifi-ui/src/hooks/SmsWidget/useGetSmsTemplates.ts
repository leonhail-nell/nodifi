import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetSmsTemplates = (application?: string, peopleId?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.SMS.Data.Responses.TemplateCategory[]>({
    queryKey: ['applications', application, 'sms', 'templates', peopleId],
    queryFn: () => client.get(`applications/${application}/sms/templates`, { peopleId }),
    enabled: !!application && !!peopleId,
  });
};
