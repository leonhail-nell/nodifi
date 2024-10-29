import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface CreateScenarioParams {
  application?: string;
}

export const useCreateScenario = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useCreateScenario'],
    mutationFn: ({ application }: CreateScenarioParams) =>
      client.post<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData, []>(
        `applications/${application}/forms/commercial-scenarios`
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
