import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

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
  return useMutation({
    mutationKey: ['useCreateScenarioSecurity'],
    mutationFn: ({ application, scenario, data }: CreateScenarioSecurityParams) =>
      clientApi.post<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData>(
        `applications/${application}/forms/commercial-scenarios/${scenario}/securities`,
        data
      ),
  });
};
