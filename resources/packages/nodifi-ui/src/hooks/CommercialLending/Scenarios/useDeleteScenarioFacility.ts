import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface DeleteScenarioFacilityParams {
  application?: string;
  scenario?: string;
  entity?: string;
  facility?: string;
}

export const useDeleteScenarioFacility = () => {
  return useMutation({
    mutationKey: ['useDeleteScenarioFacility'],
    mutationFn: ({ application, scenario, entity, facility }: DeleteScenarioFacilityParams) =>
      clientApi.delete(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}/facilities/${facility}`
      ),
  });
};
