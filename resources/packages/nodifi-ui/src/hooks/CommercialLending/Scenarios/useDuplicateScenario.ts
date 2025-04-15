import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

interface DuplicateScenarioParams {
  application?: string;
  scenario?: string;
}

export const useDuplicateScenario = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDuplicateScenario'],
    mutationFn: ({ application, scenario }: DuplicateScenarioParams) =>
      client.post(`applications/${application}/forms/commercial-scenarios/${scenario}/duplicate`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
