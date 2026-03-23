import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface DeleteScenarioSecurityParams {
  application?: string;
  scenario?: string;
  security?: number;
}

export const useDeleteScenarioSecurity = () => {
  return useMutation({
    mutationKey: ['useDeleteScenarioSecurity'],
    mutationFn: ({ application, scenario, security }: DeleteScenarioSecurityParams) =>
      clientApi.delete(`applications/${application}/forms/commercial-scenarios/${scenario}/securities/${security}`),
  });
};
