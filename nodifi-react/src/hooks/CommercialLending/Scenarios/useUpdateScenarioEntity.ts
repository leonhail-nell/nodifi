export * from './useScenarios';
import { EditScenarioEntitySchemaType } from '@/components/Blocks/CommercialLending/Scenarios/EditScenarioEntity.schema';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UpdateScenarioEntityParams {
  application?: string;
  scenario?: string;
  entity?: string;
  data?: EditScenarioEntitySchemaType;
}

export const useUpdateScenarioEntity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateScenarioEntity'],
    mutationFn: ({ application, scenario, entity, data }: UpdateScenarioEntityParams) =>
      client.patch(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}`,
        data
      ),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useScenarios'] }),
  });
};
