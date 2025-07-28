import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const usePrintBusinessApplicationConfig = (
  application?: string,
  options?: {
    enabled?: boolean;
  }
) => {
  return useQuery<App.Enablement.Data.Responses.PrintConfig.PrintConfigData>({
    queryKey: ['applications', application, 'enablement', 'print-business-application'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/print-business-application`),
    enabled: !!application && !(options?.enabled === false),
  });
};
