import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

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
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useCreateScenarioSecurity'],
    mutationFn: ({ application, scenario, data }: CreateScenarioSecurityParams) =>
      client.post<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData>(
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
