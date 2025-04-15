import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const usePrintBusinessApplicationConfig = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.PrintConfig.PrintConfigData>({
    queryKey: ['applications', application, 'enablement', 'print-business-application'],
    queryFn: () => client.get(`applications/${application}/enablement/print-business-application`),
    enabled: !!application,
  });
};
