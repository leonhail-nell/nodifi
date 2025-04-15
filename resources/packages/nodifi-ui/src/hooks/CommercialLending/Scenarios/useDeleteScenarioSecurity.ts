import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

interface DeleteScenarioSecurityParams {
  application?: string;
  scenario?: string;
  security?: number;
}

export const useDeleteScenarioSecurity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteScenarioSecurity'],
    mutationFn: ({ application, scenario, security }: DeleteScenarioSecurityParams) =>
      client.delete(`applications/${application}/forms/commercial-scenarios/${scenario}/securities/${security}`),
    onSuccess: (_, { application, scenario }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario],
      });
    },
  });
};
