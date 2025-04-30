import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface DeleteScenarioEntityParams {
  application?: string;
  scenario?: string;
  entity?: string;
}

export const useDeleteScenarioEntity = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteScenarioEntity'],
    mutationFn: ({ application, scenario, entity }: DeleteScenarioEntityParams) =>
      clientApi.delete(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}`
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
