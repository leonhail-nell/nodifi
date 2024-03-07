import { TypeOfLoanTypeWithCommercial } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useApplication = (applicationGuid: string) => {
  const { client } = useHttpClientContext();

  return useQuery<
    App.Data.Applications.ApplicationData & {
      loan: App.Data.Applications.LoanData | null;
      type: TypeOfLoanTypeWithCommercial;
    }
  >({
    queryKey: ['getApplication', applicationGuid],
    queryFn: () => client.get(`applications/${applicationGuid}`),
  });
};
