import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useApplication = (applicationGuid: string) => {
  const { client } = useHttpClientContext();

  return useQuery<
    App.Data.Applications.ApplicationData & {
      loan: App.Data.Applications.LoanData | null;
    }
  >({
    queryKey: ['getApplication', applicationGuid],
    queryFn: () => client.get(`applications/${applicationGuid}`),
  });
};
