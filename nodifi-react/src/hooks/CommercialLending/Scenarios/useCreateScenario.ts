export * from './useScenarios';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

interface CreateScenarioParams {
  application?: string;
}

export const useCreateScenario = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useCreateScenario'],
    mutationFn: ({ application }: CreateScenarioParams) =>
      client.post<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData, []>(
        `applications/${application}/forms/commercial-scenarios`
      ),
  });
};
