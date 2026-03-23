import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface DeleteScenarioParams {
  application?: string;
  scenario?: string;
}

export const useDeleteScenario = () => {
  return useMutation({
    mutationKey: ['useDeleteScenario'],
    mutationFn: ({ application, scenario }: DeleteScenarioParams) =>
      clientApi.delete(`applications/${application}/forms/commercial-scenarios/${scenario}`),
  });
};
