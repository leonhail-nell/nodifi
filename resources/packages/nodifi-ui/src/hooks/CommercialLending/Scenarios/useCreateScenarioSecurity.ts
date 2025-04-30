import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface CreateScenarioSecurityParams {
  application?: string;
  scenario?: string;
  data?: {
    businesses: string[];
    people: string[];
    description: string;
    comments: string;
  };
}

export const useCreateScenarioSecurity = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useCreateScenarioSecurity'],
    mutationFn: ({ application, scenario, data }: CreateScenarioSecurityParams) =>
      clientApi.post<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData>(
        `applications/${application}/forms/commercial-scenarios/${scenario}/securities`,
        data
      ),
    onSuccess: (_, { application, scenario }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario],
      });
    },
  });
};
