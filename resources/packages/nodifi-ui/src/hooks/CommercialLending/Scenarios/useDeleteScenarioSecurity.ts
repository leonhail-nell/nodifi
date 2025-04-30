import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface DeleteScenarioSecurityParams {
  application?: string;
  scenario?: string;
  security?: number;
}

export const useDeleteScenarioSecurity = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteScenarioSecurity'],
    mutationFn: ({ application, scenario, security }: DeleteScenarioSecurityParams) =>
      clientApi.delete(`applications/${application}/forms/commercial-scenarios/${scenario}/securities/${security}`),
    onSuccess: (_, { application, scenario }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario],
      });
    },
  });
};
