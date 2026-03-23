import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface CreateScenarioParams {
  application?: string;
}

export const useCreateScenario = () => {
  return useMutation({
    mutationKey: ['useCreateScenario'],
    mutationFn: ({ application }: CreateScenarioParams) =>
      clientApi.post<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData, []>(
        `applications/${application}/forms/commercial-scenarios`
      ),
  });
};
