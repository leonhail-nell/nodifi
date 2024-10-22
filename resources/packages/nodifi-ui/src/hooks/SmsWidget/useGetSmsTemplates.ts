import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetSmsTemplates = (application?: string, peopleId?: string) => {
  const { client } = useHttpClientContext();
  const queryParams = peopleId ? { peopleId } : {};

  return useQuery<App.SMS.Data.Responses.TemplateCategory[]>({
    queryKey: ['applications', application, 'sms', 'templates'],
    queryFn: () => client.get(`applications/${application}/sms/templates`, queryParams),
    enabled: !!application,
  });
};
