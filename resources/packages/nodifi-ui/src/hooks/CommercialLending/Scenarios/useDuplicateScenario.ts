import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface DuplicateScenarioParams {
  application?: string;
  scenario?: string;
}

export const useDuplicateScenario = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDuplicateScenario'],
    mutationFn: ({ application, scenario }: DuplicateScenarioParams) =>
      clientApi.post(`applications/${application}/forms/commercial-scenarios/${scenario}/duplicate`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
