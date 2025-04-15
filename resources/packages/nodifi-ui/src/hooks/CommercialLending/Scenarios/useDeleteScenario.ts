import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

interface DeleteScenarioParams {
  application?: string;
  scenario?: string;
}

export const useDeleteScenario = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteScenario'],
    mutationFn: ({ application, scenario }: DeleteScenarioParams) =>
      client.delete(`applications/${application}/forms/commercial-scenarios/${scenario}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
