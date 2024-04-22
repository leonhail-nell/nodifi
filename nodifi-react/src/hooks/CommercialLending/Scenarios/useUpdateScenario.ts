export * from './useScenarios';
import { EditScenarioSchemaType } from '@/pages/CommercialLending/Scenarios/EditScenario.schema';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UpdateScenarioParams {
  application?: string;
  scenario?: string;
  data: EditScenarioSchemaType;
}

export const useUpdateScenario = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateScenario'],
    mutationFn: ({ application, scenario, data }: UpdateScenarioParams) =>
      client.patch(`applications/${application}/forms/commercial-scenarios/${scenario}`, {
        ...data,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useScenario'] });
      queryClient.invalidateQueries({ queryKey: ['useScenarios'] });
      queryClient.invalidateQueries({ queryKey: ['getDebtServicingRatios'] });
    },
  });
};
