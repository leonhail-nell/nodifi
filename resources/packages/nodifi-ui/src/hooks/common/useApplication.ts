import { useHttpClientContext } from '@/providers';
import { TypeOfNodifiEnumValuesAppLoanType } from '@/types/enums';
import { useMutation, useQuery } from '@tanstack/react-query';

export const useApplication = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<
    App.Data.Applications.ApplicationData & {
      loan: App.Data.Applications.LoanData | null;
      type: Exclude<TypeOfNodifiEnumValuesAppLoanType, 'Business Funding' | 'Personal Loan'>;
    }
  >({
    queryKey: ['applications', application, 'details'],
    queryFn: () => client.get(`applications/${application}`),
    enabled: !!application,
    ...options,
  });
};

type CreateApplicationRequest = {
  owner_user_id: string;
  group_id: string;
  template: string;
};

export const useCreateApplication = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ ...data }: CreateApplicationRequest) =>
      client.post<App.Data.Applications.ApplicationData, CreateApplicationRequest>(`applications`, data),
  });
};
