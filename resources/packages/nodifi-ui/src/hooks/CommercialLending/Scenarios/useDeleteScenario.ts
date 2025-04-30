import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface DeleteScenarioParams {
  application?: string;
  scenario?: string;
}

export const useDeleteScenario = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteScenario'],
    mutationFn: ({ application, scenario }: DeleteScenarioParams) =>
      clientApi.delete(`applications/${application}/forms/commercial-scenarios/${scenario}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
