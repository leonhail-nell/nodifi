export * from './useScenarios';
import { EditScenarioEntitySchemaType } from '@/components/Blocks/CommercialLending/Scenarios/EditScenarioEntity.schema';
import { useHttpClientContext } from '@/providers';
import { HTTP_METHOD, HTTP_METHODS } from '@/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const transformRequest = (
  data: UpdateScenarioEntityParams['data'],
  method: Extract<HTTP_METHOD, 'POST' | 'PATCH'> = HTTP_METHODS.PATCH
) => {
  return {
    ...data,
    ...(method === HTTP_METHODS.PATCH ? { businessId: undefined } : { businessId: data?.businessId }),
    facilities: data?.facilities.map((facility) => ({
      ...facility,
      lender: facility.lender?.label,
      securedBy: facility.securedBy.map((s) => s.key),
    })),
  };
};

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
        transformRequest(data, HTTP_METHODS.PATCH)
      ),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useScenario'] });
      queryClient.invalidateQueries({ queryKey: ['useScenarioEntity'] });
      queryClient.invalidateQueries({ queryKey: ['getDebtServicingRatios'] });
    },
  });
};
