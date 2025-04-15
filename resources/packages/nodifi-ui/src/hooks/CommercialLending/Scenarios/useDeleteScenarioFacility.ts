import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

interface DeleteScenarioFacilityParams {
  application?: string;
  scenario?: string;
  entity?: string;
  facility?: string;
}

export const useDeleteScenarioFacility = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteScenarioFacility'],
    mutationFn: ({ application, scenario, entity, facility }: DeleteScenarioFacilityParams) =>
      client.delete(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}/facilities/${facility}`
      ),
    onSuccess: (_, { application, scenario }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario],
      });
    },
  });
};
