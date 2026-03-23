import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface DeleteScenarioEntityParams {
  application?: string;
  scenario?: string;
  entity?: string;
}

export const useDeleteScenarioEntity = () => {
  return useMutation({
    mutationKey: ['useDeleteScenarioEntity'],
    mutationFn: ({ application, scenario, entity }: DeleteScenarioEntityParams) =>
      clientApi.delete(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}`
      ),
  });
};
