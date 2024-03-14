import { useHttpClientContext } from '@/providers';
import { TypeOfNodifiEnumValuesAppLoanType } from '@/types/enums';
import { useQuery } from '@tanstack/react-query';

export const useApplication = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<
    App.Data.Applications.ApplicationData & {
      loan: App.Data.Applications.LoanData | null;
      type: Exclude<TypeOfNodifiEnumValuesAppLoanType, 'Business Funding' | 'Personal Loan' | 'No Doc'>;
    }
  >({
    queryKey: ['getApplication', application],
    queryFn: () => client.get(`applications/${application}`),
    enabled: !!application,
  });
};
