import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface DeleteScenarioFacilityParams {
  application?: string;
  scenario?: string;
  entity?: string;
  facility?: string;
}

export const useDeleteScenarioFacility = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteScenarioFacility'],
    mutationFn: ({ application, scenario, entity, facility }: DeleteScenarioFacilityParams) =>
      clientApi.delete(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}/facilities/${facility}`
      ),
    onSuccess: (_, { application, scenario }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario],
      });
    },
  });
};
