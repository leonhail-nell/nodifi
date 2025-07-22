import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface useSetPrimaryScenarioParams {
  application?: string;
  scenario?: string;
}

export const useSetPrimaryScenario = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, scenario }: useSetPrimaryScenarioParams) =>
      clientApi.post<App.Enablement.Data.Responses.PolicyData>(
        `applications/${application}/forms/commercial-scenarios/${scenario}/set-primary`
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
