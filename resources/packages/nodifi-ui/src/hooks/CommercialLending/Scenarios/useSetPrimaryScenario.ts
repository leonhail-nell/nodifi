import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface useSetPrimaryScenarioParams {
  application?: string;
  scenario?: string;
}

export const useSetPrimaryScenario = () => {
  return useMutation({
    mutationFn: ({ application, scenario }: useSetPrimaryScenarioParams) =>
      clientApi.post<App.Enablement.Data.Responses.PolicyData>(
        `applications/${application}/forms/commercial-scenarios/${scenario}/set-primary`
      ),
  });
};
