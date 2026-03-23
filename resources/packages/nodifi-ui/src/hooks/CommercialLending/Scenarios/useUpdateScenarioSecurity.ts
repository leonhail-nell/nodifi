import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface UpdateScenarioSecurityParams {
  application?: string;
  scenario?: string;
  security?: number;
  data?: {
    businesses: string[];
    people: string[];
    description: string;
    comments: string;
  };
}

export const useUpdateScenarioSecurity = () => {
  return useMutation({
    mutationKey: ['useUpdateScenarioSecurity'],
    mutationFn: ({ application, scenario, security, data }: UpdateScenarioSecurityParams) =>
      clientApi.patch(
        `applications/${application}/forms/commercial-scenarios/${scenario}/securities/${security}`,
        data
      ),
  });
};
