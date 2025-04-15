import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

interface DeleteScenarioEntityParams {
  application?: string;
  scenario?: string;
  entity?: string;
}

export const useDeleteScenarioEntity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteScenarioEntity'],
    mutationFn: ({ application, scenario, entity }: DeleteScenarioEntityParams) =>
      client.delete(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}`
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
